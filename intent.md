# M Dental clinic — Website Intent

## Project Overview

Build a public-facing website for **M Dental clinic** using Laravel. The website should help patients learn about the clinic, its people, facilities, and services, and make it easy to book an appointment online.

All public-facing content and relevant website settings must be manageable through a secure admin area so clinic staff can keep the website up to date without editing code.

## Homepage Design Direction

Design the M Dental clinic homepage with a polished, welcoming, patient-focused layout inspired by the information hierarchy and appointment-led experience of [AMD Dental Clinic](https://www.amddentalclinic.com). Use the reference for general layout inspiration only: create original M Dental clinic branding, copy, imagery, and visual details.

- **Header:** Show the M Dental clinic name or logo, straightforward navigation to key pages, and a prominent appointment-booking action. Keep the header easy to use on mobile.
- **Hero:** Lead with a strong dental-care headline, a short reassurance-focused introduction, a high-quality clinic or dental professional image, and a clear appointment call to action. Show useful trust facts nearby when configured, such as years of experience, patient count, or rating; do not display unverified claims.
- **Trust and care highlights:** Follow the hero with a concise set of reasons to choose the clinic, such as experienced staff, patient comfort, hygiene practices, modern facilities, or transparent treatment planning. Administrators must be able to manage these claims.
- **Clinic introduction:** Include a brief About Us preview with an image and a link to the full page.
- **Doctors and staff:** Feature selected profiles on the homepage with portraits, names, specialties or roles, and links to full profiles.
- **Services and facilities:** Use clear, image-supported cards or sections to preview key services and facilities, with links to their respective pages. Content and ordering should be managed through the admin area.
- **Patient guidance:** Where content is available, show common dental concerns or treatment information in concise cards that lead to relevant service details. Keep medical copy informational and avoid promising outcomes.
- **Social proof:** Feature approved patient testimonials and, if verified and configured, review-rating information.
- **Gallery and contact:** Include a visual preview of the clinic gallery and a location/contact callout, with links to the full gallery and Contact Us page.
- **Footer:** Provide contact details, opening hours, location/map link, key page links, and an appointment action.
- **Visual style:** Use a calm, clean, contemporary dental-clinic aesthetic with generous whitespace, readable typography, consistent image treatment, and accessible contrast. Establish a distinct M Dental clinic color palette and design system rather than reproducing the reference site's exact appearance.
- **Responsive behavior:** Stack sections and cards appropriately on narrow screens; keep text readable and booking/contact actions easy to reach on touch devices.
- **Content management:** Administrators should be able to edit homepage headlines, introductions, highlights, featured doctors/services/facilities, testimonials, gallery previews, calls to action, and image choices without code changes.

## Website Goals

- Make it simple for patients to understand what the clinic offers.
- Build trust by introducing the clinic, its owner, doctors, and staff.
- Make contact information and the clinic location easy to find.
- Allow patients to submit appointment booking requests online.
- Let authorized administrators manage website content and booking requests.

## Public Website Requirements

### 1. Online Appointment Booking

- Provide a clear booking action on the website.
- Collect the patient's name, contact details, requested service, preferred doctor (if applicable), preferred date and time, and any optional message.
- Validate required fields and provide a clear confirmation after a request is submitted.
- Store booking requests so administrators can review and manage them.
- Show booking request status to administrators (for example: pending, confirmed, completed, or cancelled).
- A submitted request is not a confirmed appointment until clinic staff confirms it.

### 2. Contact Us

- Provide a contact page with the clinic's address, phone number, email address, and opening hours.
- Display the clinic location on an embedded map.
- Include a contact form for general enquiries, with validation and a success confirmation.
- Make contact details and map location editable in the admin area.

### 3. About Us

- Provide an About Us page describing the clinic, its history, values, and approach to patient care.
- Allow authorized administrators to edit the page content and associated images.

### 4. Our Facilities

- Present the clinic's facilities with names, descriptions, and images.
- Allow administrators to add, edit, publish, reorder, and remove facility entries.

### 5. Our Services

- Present the dental services offered, with descriptions and optional images or other relevant details.
- Allow administrators to add, edit, publish, reorder, and remove service entries.
- Make services available for selection in the appointment booking form where appropriate.

### 6. Doctors and Staff

- Provide profiles for doctors and other relevant staff, including name, role or specialty, biography, and optional photo.
- Allow administrators to add, edit, publish, reorder, and remove profiles.
- Where relevant, associate doctors with the services they provide and make them selectable during booking.

### 7. Clinic Owner's Vision

- Provide a dedicated section or page presenting the clinic owner's vision and message.
- Allow administrators to edit the text and manage an optional owner photograph.

### 8. Patient Testimonials

- Display patient testimonials in a dedicated section or page.
- Each testimonial may include the patient's display name, quote, and optional rating or photo.
- Allow administrators to add, edit, publish, reorder, and remove testimonials.
- Testimonials must be reviewed and approved by an administrator before being displayed publicly.

### 9. Clinic Gallery

- Provide a gallery of clinic photographs.
- Allow administrators to upload images, add captions or alternative text, reorder images, and publish or unpublish them.
- Display images in a responsive layout suitable for desktop and mobile screens.

## Admin Area Requirements

- Provide authenticated access for authorized clinic administrators.
- Allow administrators to create, edit, publish/unpublish, reorder, and remove public website content for the sections above.
- Provide booking request management, including viewing request details and updating status.
- Provide management of contact details, opening hours, and map location.
- Validate submitted data and uploads, and show clear success or error messages.
- Restrict administrative functions to authorized users; public visitors must not be able to access them.

## General Expectations

- Implement the application using Laravel and follow the project's existing conventions.
- The public website should be responsive and usable on mobile, tablet, and desktop.
- Use clear navigation to reach the required public pages and the appointment booking form.
- Use accessible labels, keyboard-operable controls, and meaningful alternative text for content images.
- Do not expose private patient or booking information on public pages.

## Acceptance Criteria

- Visitors can view About Us, facilities, services, doctors and staff, the owner's vision, testimonials, and the gallery.
- Visitors can find the clinic's contact information and view its location on a map.
- Visitors can submit a booking request and receive confirmation that it was received.
- Booking requests are saved and manageable from the admin area, including status updates.
- Authorized administrators can manage all required public-facing content and contact/location settings without changing application code.
- Unauthenticated visitors cannot access the admin area or private booking details.
