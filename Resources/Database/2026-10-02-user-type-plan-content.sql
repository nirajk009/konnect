-- Editable text for the two plan cards on the mobile plan selection screen.
-- One line in bullet_points represents one benefit in the API response.
-- Existing plan IDs, names, prices, prefixes, and expiry rules are unchanged.

ALTER TABLE user_type
  ADD COLUMN sub_heading VARCHAR(255) NULL AFTER user_type,
  ADD COLUMN bullet_points TEXT NULL AFTER sub_heading;
