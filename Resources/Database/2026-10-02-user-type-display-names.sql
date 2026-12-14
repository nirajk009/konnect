-- Change only the subscription names shown to users and admins.
-- Keep the existing IDs, prices, prefixes, and yearly expiry rules.
-- ID 1: House Wife (5000) becomes Monthly.
-- ID 2: Entrepreneur (10000) becomes Yearly.

START TRANSACTION;

UPDATE user_type
SET user_type = 'Monthly'
WHERE id = 1
  AND TRIM(user_type) = 'House Wife'
  AND subscription_amount = 5000
  AND prefix = 'KWP';

UPDATE user_type
SET user_type = 'Yearly'
WHERE id = 2
  AND TRIM(user_type) = 'Entrepreneur'
  AND subscription_amount = 10000
  AND prefix = 'KWE';

COMMIT;

SELECT id, user_type, subscription_amount, prefix, status
FROM user_type
WHERE id IN (1, 2)
ORDER BY id;
