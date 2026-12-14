<?php

namespace App\Libraries;

/**
 * CI3FormValidationAdapter
 *
 * Mimics CodeIgniter 3's form_validation library so that legacy CI3-style
 * controllers work without modification in CI4.
 *
 * Supports:
 *  - set_rules($field, $label, $rules_string)
 *  - set_message($rule, $message)
 *  - run()   — returns TRUE on pass, FALSE on failure
 *  - reset_validation()
 *
 * Built-in rules handled: trim, required, min_length[n], max_length[n],
 *   exact_length[n], valid_email, numeric, integer, is_numeric,
 *   alpha, alpha_numeric, alpha_numeric_spaces, matches[field],
 *   differs[field], in_list[a,b,c], greater_than[n], less_than[n],
 *   greater_than_equal_to[n], less_than_equal_to[n].
 *
 * Callback rules: callback_<method_name>[optional_param]
 *   The controller (owner) must be set via setController().
 */
class CI3FormValidationAdapter
{
    /** @var CI3FormValidationAdapter|null  Global singleton for helper functions */
    protected static ?self $activeInstance = null;

    /** @var array  [ ['field'=>, 'label'=>, 'rules'=>[]], ... ] */
    protected array $rules = [];

    /** @var array  [ rule_name => custom_message ] */
    protected array $customMessages = [];

    /** @var array  [ field => error_message ] */
    protected array $errors = [];

    /** @var object|null  The controller instance for callback_ resolution */
    protected ?object $controller = null;

    // ----------------------------------------------------------------
    // Static registry — used by form_error() / validation_errors() helpers
    // ----------------------------------------------------------------

    /**
     * Return the most recently active adapter instance (used by global helpers).
     */
    public static function getActiveInstance(): ?self
    {
        return self::$activeInstance;
    }

    // ----------------------------------------------------------------
    // Public API
    // ----------------------------------------------------------------

    /**
     * Attach the owning controller so callback_ rules can call its methods.
     * Also registers this instance as the global active adapter.
     */
    public function setController(object $controller): void
    {
        $this->controller = $controller;
        self::$activeInstance = $this;
    }

    /**
     * set_rules('field', 'Label', 'trim|required|min_length[3]')
     */
    public function set_rules(string $field, string $label, string $rulesStr): self
    {
        $this->rules[] = [
            'field' => $field,
            'label' => $label,
            'rules' => $rulesStr,
        ];
        return $this;
    }

    /**
     * Override the error message for a specific rule.
     * set_message('required', 'The %s field is mandatory.')
     */
    public function set_message(string $rule, string $message): self
    {
        $this->customMessages[$rule] = $message;
        return $this;
    }

    /**
     * Clear all rules, messages, and errors.
     */
    public function reset_validation(): self
    {
        $this->rules          = [];
        $this->customMessages = [];
        $this->errors         = [];
        return $this;
    }

    /**
     * Run validation against $_POST data.
     * Returns TRUE if all rules pass, FALSE otherwise.
     */
    public function run(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $ruleSet) {
            $field    = $ruleSet['field'];
            $label    = $ruleSet['label'];
            $rulesStr = $ruleSet['rules'];

            // Split pipe-separated rules
            $rules = $this->parseRules($rulesStr);

            // Get the raw POST value; apply trim first if requested
            $value = isset($_POST[$field]) ? $_POST[$field] : null;

            // Apply trim early so subsequent rules see the trimmed value
            if (in_array('trim', $rules, true)) {
                $value = ($value !== null) ? trim((string)$value) : $value;
                $_POST[$field] = $value; // mirror to $_POST so the controller reads trimmed value
            }

            foreach ($rules as $ruleEntry) {
                if ($ruleEntry === 'trim') continue; // already handled

                [$ruleName, $ruleParam] = $this->splitRule($ruleEntry);

                $passed = $this->applyRule($ruleName, $ruleParam, $value, $field, $label);

                if ($passed !== true) {
                    // $passed may be FALSE or a string error message
                    if (is_string($passed)) {
                        $this->errors[$field] = $passed;
                    } else {
                        $this->errors[$field] = $this->buildErrorMessage($ruleName, $label, $ruleParam);
                    }
                    break; // one error per field (CI3 default behaviour)
                }
            }
        }

        return empty($this->errors);
    }

    /**
     * Return all error messages as an associative array [field => message].
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Return a single error string for a field (empty string if none).
     */
    public function error(string $field, string $prefix = '<p>', string $suffix = '</p>'): string
    {
        if (isset($this->errors[$field])) {
            return $prefix . $this->errors[$field] . $suffix;
        }
        return '';
    }

    /**
     * Return all errors as an HTML string (one <p> per error).
     */
    public function validation_errors(string $prefix = '<p>', string $suffix = '</p>'): string
    {
        $out = '';
        foreach ($this->errors as $msg) {
            $out .= $prefix . $msg . $suffix . "\n";
        }
        return $out;
    }

    // ----------------------------------------------------------------
    // Internal helpers
    // ----------------------------------------------------------------

    /**
     * Parse a CI3 rules string into an array of rule tokens.
     * Handles rules with parameters: min_length[3], callback_foo[bar]
     */
    protected function parseRules(string $rulesStr): array
    {
        // Split on | but NOT inside brackets
        $rules   = [];
        $depth   = 0;
        $current = '';
        for ($i = 0, $len = strlen($rulesStr); $i < $len; $i++) {
            $ch = $rulesStr[$i];
            if ($ch === '[')      { $depth++; $current .= $ch; }
            elseif ($ch === ']')  { $depth--; $current .= $ch; }
            elseif ($ch === '|' && $depth === 0) { $rules[] = trim($current); $current = ''; }
            else                  { $current .= $ch; }
        }
        if ($current !== '') $rules[] = trim($current);
        return $rules;
    }

    /**
     * Split "rule_name[param]" into ['rule_name', 'param'].
     */
    protected function splitRule(string $ruleEntry): array
    {
        if (preg_match('/^([^\[]+)\[(.+)\]$/', $ruleEntry, $m)) {
            return [$m[1], $m[2]];
        }
        return [$ruleEntry, null];
    }

    /**
     * Apply a single rule. Returns TRUE on pass, FALSE or string on failure.
     */
    protected function applyRule(string $rule, ?string $param, mixed $value, string $field, string $label): bool|string
    {
        // Callback rule: callback_method_name[optional_param]
        if (str_starts_with($rule, 'callback_')) {
            return $this->runCallback(substr($rule, 9), $param, $value);
        }

        $strValue = ($value !== null) ? (string)$value : '';

        return match($rule) {
            'required'               => ($strValue !== '') ?: false,
            'valid_email'            => ($strValue === '' || filter_var($strValue, FILTER_VALIDATE_EMAIL) !== false),
            'numeric'                => ($strValue === '' || is_numeric($strValue)),
            'integer'                => ($strValue === '' || (bool)preg_match('/^-?\d+$/', $strValue)),
            'is_numeric'             => ($strValue === '' || is_numeric($strValue)),
            'alpha'                  => ($strValue === '' || (bool)preg_match('/^[a-zA-Z]+$/', $strValue)),
            'alpha_numeric'          => ($strValue === '' || (bool)preg_match('/^[a-zA-Z0-9]+$/', $strValue)),
            'alpha_numeric_spaces'   => ($strValue === '' || (bool)preg_match('/^[a-zA-Z0-9 ]+$/', $strValue)),
            'min_length'             => ($strValue === '' || mb_strlen($strValue) >= (int)$param),
            'max_length'             => ($strValue === '' || mb_strlen($strValue) <= (int)$param),
            'exact_length'           => ($strValue === '' || mb_strlen($strValue) === (int)$param),
            'greater_than'           => ($strValue === '' || (is_numeric($strValue) && $strValue > $param)),
            'less_than'              => ($strValue === '' || (is_numeric($strValue) && $strValue < $param)),
            'greater_than_equal_to'  => ($strValue === '' || (is_numeric($strValue) && $strValue >= $param)),
            'less_than_equal_to'     => ($strValue === '' || (is_numeric($strValue) && $strValue <= $param)),
            'matches'                => ($strValue === '' || $strValue === (isset($_POST[$param]) ? $_POST[$param] : '')),
            'differs'                => ($strValue === '' || $strValue !== (isset($_POST[$param]) ? $_POST[$param] : '')),
            'in_list'                => ($strValue === '' || in_array($strValue, explode(',', (string)$param), true)),
            'trim'                   => true, // handled before loop
            default                  => true, // unknown rules pass silently
        };
    }

    /**
     * Run a callback_ rule against the owning controller.
     */
    protected function runCallback(string $method, ?string $param, mixed $value): bool|string
    {
        if ($this->controller !== null && method_exists($this->controller, $method)) {
            $result = ($param !== null)
                ? $this->controller->{$method}($value, $param)
                : $this->controller->{$method}($value);

            // CI3 convention: return TRUE = pass, FALSE = fail, string = custom error
            if ($result === false) return false;
            if (is_string($result)) return $result; // custom error message returned by callback
            return true;
        }
        // If controller or method not found, pass silently (graceful degradation)
        return true;
    }

    /**
     * Build a human-readable error message, respecting custom messages.
     */
    protected function buildErrorMessage(string $rule, string $label, ?string $param): string
    {
        // Check for a custom message set via set_message()
        if (isset($this->customMessages[$rule])) {
            return str_replace('%s', $label, $this->customMessages[$rule]);
        }

        return match($rule) {
            'required'               => "The {$label} field is required.",
            'valid_email'            => "The {$label} field must contain a valid email address.",
            'numeric'                => "The {$label} field must contain only numbers.",
            'integer'                => "The {$label} field must contain an integer.",
            'is_numeric'             => "The {$label} field must contain only numeric characters.",
            'alpha'                  => "The {$label} field may only contain alphabetical characters.",
            'alpha_numeric'          => "The {$label} field may only contain alpha-numeric characters.",
            'alpha_numeric_spaces'   => "The {$label} field may only contain alpha-numeric characters and spaces.",
            'min_length'             => "The {$label} field must be at least {$param} characters in length.",
            'max_length'             => "The {$label} field cannot exceed {$param} characters in length.",
            'exact_length'           => "The {$label} field must be exactly {$param} characters in length.",
            'greater_than'           => "The {$label} field must contain a number greater than {$param}.",
            'less_than'              => "The {$label} field must contain a number less than {$param}.",
            'greater_than_equal_to'  => "The {$label} field must contain a number greater than or equal to {$param}.",
            'less_than_equal_to'     => "The {$label} field must contain a number less than or equal to {$param}.",
            'matches'                => "The {$label} field does not match the {$param} field.",
            'differs'                => "The {$label} field must differ from the {$param} field.",
            'in_list'                => "The {$label} field must be one of: {$param}.",
            default                  => "The {$label} field is invalid.",
        };
    }
}
