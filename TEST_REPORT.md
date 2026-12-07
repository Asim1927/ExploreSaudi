# Explore Saudi Test Report

**Course:** SENG 362 - Web Engineering  
**Project:** Explore Saudi - Local Tour Listing and Booking  
**Environment:** Local XAMPP installation

## Manual test results

The following results reflect the 10 confirmed manual tests.

| Test ID | Test Case | Test Steps | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- |
| TC-01 | User Registration | Open Register, enter valid account details, and submit the form. | An account is created in the database and the user is directed to Log In. | The account was saved and the Log In page opened. | Pass |
| TC-02 | User Login | Open Log In and submit the registered email address and password. | The user is authenticated and can access signed-in features. | Login succeeded and the signed-in navigation appeared. | Pass |
| TC-03 | User Logout | Select Log Out from the signed-in navigation. | The session ends and the site returns to its signed-out state. | The session ended and the Log In link appeared on the home page. | Pass |
| TC-04 | Create Tour | Sign in as an administrator, select Add Tour, enter valid tour details, and save. | The tour is saved and appears in the administration list. | The tour was added and appeared in the administration list. | Pass |
| TC-05 | Read Tour | Open Explore Tours and select View Details for an available tour. | The selected tour's details are displayed. | The tour details page displayed the selected tour and its information. | Pass |
| TC-06 | Update Tour | Open a tour in the administration panel, edit its details, and save. | The changes are saved and appear on the tour details page. | The changes were saved and displayed on the tour details page. | Pass |
| TC-07 | Delete Tour | In the administration panel, select Delete for a test tour with no bookings and confirm. | The tour is removed from the administration list and the public listing. | The tour was deleted and no longer appeared in either list. | Pass |
| TC-08 | Book a Tour | Sign in, open an available tour, enter a valid number of guests, and confirm. | The booking is saved and My Bookings shows the confirmation. | A confirmation message appeared and the booking was listed under My Bookings. | Pass |
| TC-09 | Cancel Booking | Open My Bookings and cancel a confirmed booking before departure. | The booking status changes to Cancelled and its seats become available again. | The booking was marked Cancelled and the seats were restored. | Pass |
| TC-10 | Mobile Responsive Design | View the home page at desktop and mobile widths and check the navigation and destination cards. | The navigation and cards adapt to the screen width and remain usable. | The layout adapted to both widths, including a single column of destination cards on mobile. | Pass |

## Mobile Lighthouse results

| Category | Before | After |
| --- | ---: | ---: |
| Performance | 90 | 100 |
| Accessibility | 100 | 100 |
| Best Practices | 100 | 100 |
| SEO | 100 | 100 |

## Implemented performance improvements

1. **Browser caching.** Apache sets a 30-day cache lifetime for images and a 7-day lifetime for CSS and JavaScript. Versioned CSS and JavaScript URLs let browsers fetch updated files when they change. Account, booking, and administration pages use private, no-store caching directives.
2. **WebP image optimization.** The home page uses compressed WebP images in multiple sizes so the browser can choose an appropriate file for the screen. The main image loads with high priority, and destination card images load lazily.
