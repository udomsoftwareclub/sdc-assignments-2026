# Lecture Venue Finder

Lecture Venue Finder is a student-facing web prototype for locating available lecture rooms at the University of Dodoma. It helps students check room availability, capacity, location, and facilities before choosing a venue for individual or group study.

## Project goals

- Reduce the time students spend looking for an available room.
- Present room availability in a clear, consistent format.
- Help students choose rooms based on location and capacity.
- Establish a simple workflow for security staff to keep room status current.

## Target users

- **Students:** Find suitable rooms for private study or group discussions.
- **Student group representatives:** Compare room locations and capacities.
- **Security guards:** Maintain accurate occupancy information.

## Main user journeys

### Student

1. Open the application and log in.
2. Search for rooms by building or block.
3. Review availability, capacity, and location.
4. Open a room's details page.
5. Choose a suitable room.

### Security guard

1. Open the application and log in.
2. Open the room management dashboard.
3. Verify a room's actual occupancy.
4. Update and save the room status.

## Prototype pages

| Page | Purpose |
| --- | --- |
| `../session-04/index.html` | Login page |
| `../session-04/dashboard.html` | Room search and availability overview |
| `../session-04/action.html` | Selected room details |

The prototype is intentionally static. Authentication, room search filtering, booking, and live status updates require a backend and database.

## Design and implementation

- Semantic HTML5 structure.
- Shared CSS for consistent styling.
- Responsive layout for mobile and desktop screens.
- Clear status labels for available, occupied, and unverified rooms.
- Accessible form labels, navigation, and keyboard focus states.

## How to run

Open `../session-04/index.html` in a browser. The login form navigates to the dashboard, and the dashboard links to the room details page.

## Project files

- `../session-01/brief.md` — project brief and requirements.
- `README.md` — project overview and user journeys.
- `../session-03/` — Figma reference and exported interface previews.
- `../session-04/` — current HTML and CSS prototype.
