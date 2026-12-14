-- Other legacy account paths omit type_of_user and used the default of 2.
-- New mobile signup explicitly saves NULL until a plan is selected.
-- Keep NULL allowed, but restore the old default for those other paths.

ALTER TABLE login_master
  MODIFY COLUMN type_of_user INT NULL DEFAULT 2;
