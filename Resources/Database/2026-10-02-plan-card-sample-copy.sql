-- Sample text for the two mobile plan cards.
-- Only fills cards that are still empty; existing admin text is preserved.
-- Plan IDs, prices, prefixes, and existing user memberships are unchanged.

UPDATE user_type
SET sub_heading = 'A flexible way to stay connected with your circle.',
    bullet_points = CONCAT(
      'One month of membership access', CHAR(10),
      'Connect with members in your circle', CHAR(10),
      'Explore events and workshops', CHAR(10),
      'See community updates'
    )
WHERE id = 1
  AND COALESCE(TRIM(sub_heading), '') = ''
  AND COALESCE(TRIM(bullet_points), '') = '';

UPDATE user_type
SET sub_heading = 'Stay connected with your community all year.',
    bullet_points = CONCAT(
      'One year of membership access', CHAR(10),
      'Connect with members in your circle', CHAR(10),
      'Explore events and workshops', CHAR(10),
      'See community updates'
    )
WHERE id = 2
  AND COALESCE(TRIM(sub_heading), '') = ''
  AND COALESCE(TRIM(bullet_points), '') = '';
