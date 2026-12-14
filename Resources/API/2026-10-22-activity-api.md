# Activity screen API

Base URL: `https://konnectpartner.edigillence.com/api/`

Send `x-api-key: <token>` or `Authorization: Bearer <token>`.
These endpoints require an active member. No `version` header is required.

## List and filters

```http
GET user_api/activity?type=referral&direction=given&month=10&year=2026&page=1&per_page=20
```

| Parameter | Values | Default |
| --- | --- | --- |
| type | `referral`, `eye_to_eye`, `business` | `referral` |
| direction | `given`, `received` | `given` |
| month | 1–12 | Current month in India |
| year | 2000–2100 | Current year in India |
| page | Positive integer | 1 |
| per_page | 1–50 | 20 |

The same response shape serves all three tabs. It includes the selected filters,
tab counts, Given/Received counts, month/year dropdown options, a referral code,
the action for the + button, cards, and pagination.

Example response below uses sample values. The real response also includes all
12 `month_options` and the available `year_options`.

```json
{
  "success": true,
  "status": 200,
  "message": "Activity fetched successfully.",
  "data": {
    "filters": {"type": "referral", "direction": "given", "month": 10, "year": 2026},
    "tabs": [
      {"key": "referral", "label": "Referral", "count": 1},
      {"key": "eye_to_eye", "label": "Eye-to-Eye", "count": 0},
      {"key": "business", "label": "Business", "count": 0}
    ],
    "counts": {
      "referral": {"given": 1, "received": 0, "total": 1},
      "eye_to_eye": {"given": 0, "received": 0, "total": 0},
      "business": {"given": 0, "received": 0, "total": 0}
    },
    "referral_code": "MEMBER_CODE",
    "create_action": {"method": "POST", "endpoint": "/api/user_api/signup", "referral_field": "referral_code"},
    "items": [
      {
        "id": 101,
        "type": "referral",
        "direction": "given",
        "member": {
          "id": 101,
          "name": "Example Member",
          "initials": "EM",
          "company": "Example Company",
          "profession": "Consultant",
          "profile_photo": "https://konnectpartner.edigillence.com/assets/images/small/user_image.jpg",
          "is_verified": false
        },
        "tag": "Signup Referral",
        "description": "Joined using your referral.",
        "amount": null,
        "currency": null,
        "status": "pending_plan",
        "status_label": "Plan Pending",
        "activity_at": "2026-10-22 12:00:00",
        "created_at": "2026-10-22 12:00:00",
        "detail_endpoint": "/api/user_api/activity_detail?type=referral&id=101"
      }
    ],
    "pagination": {"page": 1, "per_page": 20, "total": 1, "total_pages": 1, "has_more": false}
  }
}
```

Counts use the selected calendar month/year and include both directions. Referral
dates use signup `created_date`; business uses transaction `created_date`;
Eye-to-Eye uses the meeting date, falling back to creation date for old records
without a meeting date. `activity_at` is the date to display and `created_at` is
the time the record was entered. Dates are returned as stored, without a timezone
suffix; new records are written using India time. Signup records created before
this change retain their stored timestamps.

Referral means the signup relationship in `login_master.parent_user`:

- Given: members who signed up with your referral.
- Received: the member who referred you, shown in the month you signed up. A
  signup has at most one referrer.
- This tab does not read business referral slips.
- Signup referrals have no stored deal amount or lead temperature. Hide the
  amount strip when `amount` is null. Use the returned membership status instead
  of mockup labels such as Hot Lead or Expected.

Referral statuses: `pending_plan`, `active`, `inactive`, `expired`.
Business statuses: `pending`, `completed`, `cancelled`.
Eye-to-Eye statuses: `pending`, `confirmed`, `cancelled`.
`member.is_verified` reflects the member's existing `is_approved` flag.

## Details button

```http
GET user_api/activity_detail?type=referral&id=101
GET user_api/activity_detail?type=eye_to_eye&id=202
GET user_api/activity_detail?type=business&id=303
```

For referrals, `id` is the referred member ID. For meetings and business, it is
the `business_payment_transaction.id`. Use each card's `detail_endpoint`.
Only the referrer/referred member or transaction participants can read a record.
An unrelated or missing record returns 404.

The detail response has the same card fields plus `details`:

```json
{"referrer_id": 100, "referred_user_id": 101, "join_date": "2026-10-22", "plan_id": null}
```

For Eye-to-Eye, details contain `date`, `location`, `topic`, and `reason`.
For Business, details contain `transaction_type`, `contact_type`, `rating`,
`review`, and `reason`.

## Add an Eye-to-Eye meeting

```http
POST user_api/activity
Content-Type: application/json
```

```json
{
  "type": "eye_to_eye",
  "direction": "given",
  "member_id": 101,
  "date": "2026-10-22",
  "location": "Chapter office",
  "topic": "Discuss business collaboration"
}
```

## Add Business

```http
POST user_api/activity
Content-Type: application/json
```

```json
{
  "type": "business",
  "direction": "given",
  "member_id": 101,
  "amount": 25000,
  "transaction_type": "new",
  "contact_type": 1,
  "rating": 5,
  "review": 1
}
```

`direction` accepts given/received and defaults to given. `member_id` must be
another active member. The authenticated member is always the other participant;
client `userId` values cannot change that identity.

`transaction_type` accepts `new`/`repeat` and defaults to new. `amount` must be
positive, have at most two decimal places, and fit the existing amount column.
`contact_type` is optional: 1 Konnect, 2 Friend, 3 Tier 3+. `rating` is optional
(1–5). `review` is optional: 1 Best, 2 Good, 3 Fair, 4 Can Improve. The existing
module stores a review code, not a free-text deal description.

Both creation requests return HTTP 201 with the saved detail card and status
`pending`. Existing admin confirmation/approval handles these entries. Creating
an activity does not award points or commissions before approval.

## Add a signup referral

Use the existing `POST user_api/signup` request with all its normal required
fields, plus optional `referral_code` containing the referrer's member code.
Alternatively, pass `parent_user` with the referrer's member ID. If both are
supplied, they must identify the same member. Blank values or `parent_user: 0`
mean no referral. Invalid, ambiguous, inactive, or deleted referrers are rejected.
The response includes `data.referrer_id` (null when no referrer was supplied).

The signup + button should open the signup/invite flow using the list response's
`referral_code`. Posting `type: referral` to the activity creation endpoint is
rejected; the referral is created when the member actually signs up.

## Existing admin controls

- Referring member: User Management → edit member → existing `parent_user`
  selector. Signup API now fills this same field.
- Member card name, company, profession, photo and verification: existing member
  and business profile fields.
- Business entries and approvals: `/admin/business_transaction`.
- Eye-to-Eye meetings and approvals: `/admin/business_eyetoeye_management`.
- No new admin fields or database ALTER statements are needed.

Missing/invalid tokens return 401. Pending onboarding accounts on this active
member screen return 403. Invalid filters or creation data return 400. Empty
lists return 200 with `items: []` and pagination total 0.

Local integration verification covered signup referral codes and member IDs,
Given/Received relationships, month boundaries, both create types, token identity,
participant-only details, invalid inputs, auth errors, and existing home API
compatibility. Temporary test users and transactions were removed afterward.
