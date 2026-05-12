### Please implement a new feature: Implement the rental car feature for users.

### Goal: The feature is help user search for an available car to rent, booking it, direct them to the payment options, and then finish the booking process.

### Dive deeper into specific components:
- explain the main architecture patterns used here
- what are the key data models?
- how does the existing payment module work?
- how is authentication handled?

### Workflow:
- Start by creating a new git branch feature/[car-rent].
- Create a detailed plan first.
- Implement changes incrementally, creating tests for each part.
- Ensure proper error handling and logging. Finally, summarize the changes and prepare for a PR.
- Read the GIT_WORKFLOW.md for more detailed instruction about commiting changes.


### List of endpoints:

Car Rent Display Price:
https://admin.eazyproperty.co.id/api/v1/booking_car/display_price?mode=2&date_start=2026-06-01&date_end=2026-06-03&id_car=1&driver=1

Car Rent Get Car:
https://admin.eazyproperty.co.id/api/v1/booking_car/get_car?mode=2&date_start=2026-06-01&date_end=2026-06-03&pickup_long=123&pickup_lat=123&pickup_name=test%20place&pickup_detail=address%20test%20place

Create booking:
https://admin.eazyproperty.co.id/api/v1/booking_car/create

Payment Car Rent:
https://admin.eazyproperty.co.id/api/v1/booking_car/pay