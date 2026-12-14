# Team & Users API

Base URL: `https://konnectpartner.edigillence.com/api/`

Send `x-api-key: <token>` or `Authorization: Bearer <token>` on every endpoint except invitation preview. No `version` header is needed. Team management requires an active member account. The invited account must finish signup and plan selection before accepting.

`team_id` is the **company owner's `login_master.id`**. Omit it to manage or view your own company team. Call `teams` first when an account belongs to another company team. Team role and permission labels are stored separately from existing chapter/forum roles and do not change permissions on old business, billing or chapter APIs.

## Directory screen

```http
GET team_api/teams
GET team_api/members?team_id=1237&tab=all&q=&role=&permission=&page=1&per_page=20
```

`tab`: `all`, `active`, `pending`, `admins`, `inactive`. Search matches name, email, team role and job title. `role` and `permission` are optional filters. The `admins` tab includes the owner and active members with `full_access`. Counts come from real team records; the 24/18/4/2 numbers in the design are examples.

```json
{
  "success": true,
  "status": 200,
  "message": "Team members fetched successfully.",
  "data": {
    "team": {"owner_user_id": 1237, "name": "Rahul Enterprises", "can_manage": true},
    "counts": {"all": 2, "active": 1, "pending": 1, "inactive": 0, "admins": 1},
    "tabs": [
      {"key": "all", "label": "All", "count": 2},
      {"key": "active", "label": "Active", "count": 1},
      {"key": "pending", "label": "Pending", "count": 1},
      {"key": "admins", "label": "Admins", "count": 1},
      {"key": "inactive", "label": "Inactive", "count": 0}
    ],
    "items": [
      {"id": 0, "user_id": 1237, "team_id": 1237, "name": "Rahul Sharma", "email": "vipul01@gmail.com", "job_title": "Entrepreneur", "company_name": "Rahul Enterprises", "photo_url": null, "role": "owner", "role_label": "Owner", "permission": "full_access", "permission_label": "Full Access", "status": "active", "invited_at": null, "accepted_at": null, "invite_expires_at": null, "invite_delivery": null, "is_owner": true},
      {"id": 10, "user_id": null, "team_id": 1237, "name": "David Sterling", "email": "david@example.com", "job_title": "Procurement Lead", "company_name": null, "photo_url": null, "role": "member", "role_label": "Member", "permission": "standard_member", "permission_label": "Standard Member", "status": "pending", "invited_at": "2026-10-22 14:00:00", "accepted_at": null, "invite_expires_at": "2026-10-29 14:00:00", "invite_delivery": "link", "is_owner": false}
    ],
    "pagination": {"page": 1, "per_page": 20, "total": 2, "total_pages": 1, "has_more": false}
  }
}
```

The owner is an automatic row with `id: 0` and cannot be edited or deactivated. Pending invitations have `user_id: null`. No fabricated last seen time is returned because the existing login data does not reliably provide it.

## Invite screen and sending

```http
GET team_api/invite_options?team_id=1237
POST team_api/invite
Content-Type: application/json

{"team_id":1237,"name":"David Sterling","email":"david@example.com","job_title":"Procurement Lead","role":"member","permission":"standard_member","delivery":"link"}
```

Roles: `team_admin`, `chapter_leader`, `deputy_leader`, `forum_leader`, `member`. Permissions: `full_access`, `billing_management`, `standard_member`, `view_audit`. The invite options endpoint returns labels and defaults for the form.

The default `delivery` is `link`. The app should share `invite_url` with its normal share sheet. Set `delivery: "email"` to attempt an email from the configured server mail service. If mail cannot be sent, the response says the link is ready to share and reports `delivery: "link"`; it does not claim that an email was sent.

```json
{
  "success": true,
  "status": 201,
  "message": "Invitation ready to share.",
  "data": {
    "id": 10,
    "team_id": 1237,
    "email": "david@example.com",
    "status": "pending",
    "invite_url": "https://konnectpartner.edigillence.com/team-invite/<64-character-code>",
    "invite_token": "<64-character-code>",
    "expires_at": "2026-10-29 14:00:00",
    "delivery": "link"
  }
}
```

The code is returned only when created or resent. The database stores its SHA-256 hash. It expires after seven days and can be accepted once.

## Preview and accept

```http
GET team_invitation_api/preview?token=<64-character-code>
POST team_api/accept
x-api-key: <invited account's token>
Content-Type: application/json

{"invite_token":"<64-character-code>"}
```

Preview is public and returns the team name, invited email, role, permission and expiry for the app's accept screen. Accept requires the signed in account email to match the invitation email. A person without an account signs up and selects a plan first. A successful accept links their existing account to the team and returns:

```json
{"success":true,"status":200,"message":"Invitation accepted.","data":{"team_id":1237,"member_id":10,"status":"active"}}
```

The share link also opens a simple web page showing the invitation code and the email that must sign in. The Flutter app can read the token from the URL and call preview then accept.

To decline, the invited account sends `POST team_api/decline` with `{"invite_token":"<code>"}`. This removes the pending invitation. A team manager can cancel a pending invitation with `POST team_api/revoke` and `{"team_id":1237,"member_id":10}`. Neither action works after acceptance.

## Resend, edit, deactivate and reactivate

```http
POST team_api/resend
Content-Type: application/json

{"team_id":1237,"member_id":10,"delivery":"link"}
```

Resend works for pending invitations. It invalidates the old link, starts a new seven day expiry, and returns the new `invite_url` and `invite_token`.

```http
POST team_api/update
Content-Type: application/json

{"team_id":1237,"member_id":10,"role":"team_admin","permission":"full_access","job_title":"Operations Lead","status":"inactive"}
```

Send only the fields to change: `name`, `job_title`, `role`, `permission`, `status`. `status` can be `inactive` or `active` for accepted members. Pending members must accept before activation. The owner cannot be changed through this endpoint.

Only the owner or an active team member with `full_access` can invite, resend, edit or export. Other active team members can read the directory. An inactive member loses access to that team but can still access their own account and other teams.

## Export

```http
GET team_api/export?team_id=1237
```

Returns a CSV attachment with name, email, job title, team role, permission, status, invited time and accepted time.

## Admin panel

Open `/admin/team_management` or **Team & Users** in the admin sidebar. Staff with User Management rights can filter team records and change names, job titles, team roles, permission labels and active status. They can create and rotate invitation links or revoke pending invitations. The company owner appears in the app automatically; the admin list shows invitation/member records. Creating or rotating a link in admin does not send email; staff copy the displayed link.

Migration: `Resources/Database/2026-10-22-team-users.sql`. Change notes: `Resources/Database/2026-10-22-team-users.txt`.
