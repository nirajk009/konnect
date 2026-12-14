-- New signups do not have a subscription until they select a plan.
-- Existing users keep their current plan ID and expiry date.

ALTER TABLE login_master
  MODIFY COLUMN type_of_user INT NULL DEFAULT NULL;
