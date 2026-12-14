<?php

namespace App\Libraries;

use CodeIgniter\Session\Session;
use ArrayAccess;
use Countable;
use IteratorAggregate;
use ArrayIterator;

#[ \AllowDynamicProperties ]
class CI3SessionData implements ArrayAccess, Countable, IteratorAggregate
{
    protected array $data = [];

    public function __construct($data = [])
    {
        if (is_array($data)) {
            $this->data = $data;
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        $val = $this->data[$offset] ?? null;
        if (is_array($val)) {
            return new self($val);
        }
        return $val;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
        } else {
            $this->data[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }

    public function count(): int
    {
        return count($this->data);
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->data);
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function __get($name)
    {
        return $this->data[$name] ?? null;
    }

    public function __isset($name)
    {
        return isset($this->data[$name]);
    }

    public function __set($name, $value)
    {
        $this->data[$name] = $value;
    }

    public function __toString(): string
    {
        if (empty($this->data)) {
            return '';
        }
        if (isset($this->data[0]) && is_string($this->data[0])) {
            return $this->data[0];
        }
        return is_string($this->data) ? $this->data : json_encode($this->data);
    }
}

#[ \AllowDynamicProperties ]
class CI3SessionWrapper
{
    /** @var Session */
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    public function userdata($key = null)
    {
        if ($key === null) {
            return $this->session->get();
        }
        $val = $this->session->get($key);
        if (is_array($val) || $val === null || $val === false) {
            return new CI3SessionData(is_array($val) ? $val : []);
        }
        return $val;
    }

    public function set_userdata($data, $value = null)
    {
        if (is_array($data)) {
            $this->session->set($data);
        } else {
            $this->session->set($data, $value);
        }
    }

    public function unset_userdata($key)
    {
        if (is_array($key)) {
            foreach ($key as $k) {
                $this->session->remove($k);
            }
        } else {
            $this->session->remove($key);
        }
    }

    public function flashdata($key = null)
    {
        if ($key === null) {
            return $this->session->getFlashdata();
        }
        $val = $this->session->getFlashdata($key);
        if (is_array($val) || $val === null || $val === false) {
            return new CI3SessionData(is_array($val) ? $val : []);
        }
        return $val;
    }

    public function set_flashdata($data, $value = null)
    {
        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $this->session->setFlashdata($k, $v);
            }
        } else {
            $this->session->setFlashdata($data, $value);
        }
    }

    public function keep_flashdata($key)
    {
        $this->session->keepFlashdata($key);
    }

    public function get($key = null)
    {
        return $this->userdata($key);
    }

    public function set($data, $value = null)
    {
        return $this->session->set($data, $value);
    }

    public function remove($key)
    {
        return $this->session->remove($key);
    }

    public function has($key)
    {
        return $this->session->has($key);
    }

    public function destroy()
    {
        return $this->session->destroy();
    }

    public function __get($name)
    {
        return $this->userdata($name);
    }

    public function __set($name, $value)
    {
        $this->session->set($name, $value);
    }
}
