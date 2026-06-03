# Grace in the Quiet CMS

## Database Name

grace_in_the_quiet

---

# Tables

## users

Purpose:
Admin authentication

Fields:

id
full_name
email
password
role
created_at

---

## blog_categories

Purpose:
Blog categories

Fields:

id
name
slug
created_at

---

## blogs

Purpose:
Blog posts and devotionals

Fields:

id
category_id
title
slug
featured_image
excerpt
content
status
published_at
created_by
created_at

Relationships:

category_id -> blog_categories.id
created_by -> users.id

---

## resources

Purpose:
PDF downloads

Fields:

id
title
description
file_path
created_at

---

## events

Purpose:
Webinars and events

Fields:

id
title
description
event_date
location
registration_link
image
created_at

---

## services

Purpose:
Christian CBT Coaching packages

Fields:

id
title
description
price
duration
status
created_at

---

## inquiries

Purpose:
Contact form submissions

Fields:

id
full_name
email
subject
message
created_at

---

## bookings

Purpose:
Coaching session requests

Fields:

id
full_name
email
phone
service_id
preferred_date
notes
status
created_at

Relationship:

service_id -> services.id

---

## prayer_requests

Purpose:
Prayer request submissions

Fields:

id
full_name
email
request
is_anonymous
status
created_at

---

## testimonials

Purpose:
Client testimonials

Fields:

id
full_name
occupation
testimonial
image
status
is_featured
created_at

---

## donation_settings

Purpose:
Donation information

Fields:

id
gcash_name
gcash_number
gcash_qr
paypal_link
bank_details
donation_message
is_active
updated_at

---

## settings

Purpose:
Website settings

Fields:

id
site_name
logo
email
phone
address
facebook
instagram
youtube
updated_at

Email: admin@example.com
Password: StrongPassword123!
