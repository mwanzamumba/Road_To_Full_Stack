# Admin API

Server-side admin endpoints are under `/admin/api/` and require:

- A valid Firebase ID token (send in `Authorization: Bearer <ID_TOKEN>` header)
- The calling user's `Users` document in Firestore must have `role: "admin"`.

Example endpoints:

- `GET /admin/api/events.php` — list events
- `GET /admin/api/events.php?id=<docId>` — get a single event
- `POST /admin/api/events.php` — create event (JSON body)
- `PUT /admin/api/events.php?id=<docId>` — update event (JSON body)
- `DELETE /admin/api/events.php?id=<docId>` — delete event

Use the service account JSON at `firebase/serviceAccount.json` for server-side token verification.

Testing with curl:

```bash
curl -H "Authorization: Bearer $ID_TOKEN" http://localhost:8000/admin/api/events.php
```
