# Project Name: UDOM HostelNet Tracker

## Problem Statement
Students living in UDOM hostels (such as CIVE, Social Sciences, and CoED blocks) frequently experience sudden Wi-Fi dropouts, weak router signals, or complete internet outages during evening study hours when they need to submit assignments on SR2/Moodle or conduct research. Because there is no centralized way to report dead access points or check which hostel blocks currently have working internet, students waste money on mobile data bundles or walk across campus at night searching for a working connection, while ICT technicians remain unaware of localized router failures for days.

## Target Users
- **Hostel Resident Students:** Need real-time updates on internet status in their block and a fast way to report dead Wi-Fi routers.
- **DICT / ICT Network Technicians:** Need accurate, block-by-block outage reports to locate and repair faulty access points quickly.
- **Hostel Wardens / Block Leaders:** Need visibility into ongoing connectivity issues affecting students in their residential blocks.

## User Stories
- As a hostel student, I want to check the live internet status of each hostel block so that I know whether my block's Wi-Fi is working before starting an online quiz or download.
- As a hostel student, I want to report a dead or slow Wi-Fi access point by selecting my block and floor so that ICT technicians are notified immediately.
- As a student with an urgent deadline, I want to see nearby study areas or blocks with active internet so that I do not waste time walking around campus at night.
- As an ICT technician, I want to view a prioritized list of reported hostel router outages by block so that I can dispatch repair teams efficiently.
- As an ICT technician, I want to mark a reported outage as resolved so that students know when Wi-Fi in their block has been restored.

## User Flow
1. **Open App:** Student opens UDOM HostelNet Tracker on their phone or laptop.
2. **Log In:** Student enters their UDOM Registration Number and password, then clicks **Sign In**.
3. **View Dashboard:** Student sees a live status board of UDOM hostel blocks (Online, Slow, or Down) and recent outage reports.
4. **Report Outage (Action):** Student clicks **Report Wi-Fi Issue** to open the reporting form.
5. **Submit Report:** Student selects their Hostel Name, Block/Floor, and issue type (No Signal, No Internet, Very Slow), then clicks **Submit Report**.
6. **Confirmation:** App returns to the Dashboard showing their newly submitted report as "Pending Technician Review."