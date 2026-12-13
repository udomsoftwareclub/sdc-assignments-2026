## DormNet - Peer to Peer Campaus Wi-Fi Sharing Platform

A web-based captive portal and marketplace that connects router owners with nearby college students, enabling affordable, on-demand Wi-Fi access via mobile money without requiring app download or prior internet data.

---

## |book| Problem Statement

* **Students (consumers): ** College students living in campus dormitories without instituitional Wi-Fi who need affordable fast, and reliable internet for studying, streaming lectures and downloading course marterials.

* **Router Owners(hosts): **Students, hostel wardens, or nearby residents/shop owners who already pay for private routers (4G/5G or Fiber) and want to secure, automated way to share excess bandwidth and earn passsive income.

---

## |star| Key Features and User Stories

### For Students (Consumers)
* **Zero- Data captive portal redirection: **Automatically redirects a student's browser to the payment portal upon connecting to an open host Wi-Fi network no existing mobile data or app download required.

 * **Dormitory Block discovery: **Filter available wifi hotspots by specific dormitory block and floor to find the strongest signal nearby

 * **Flexible mobile money checkout: **Purchases time-based or data-based bundles(e.g, 500TZS for 2 hours)using mobile money.

 * **Cross- Device voucher codes: **Pay via phone and receive an instant voucher code to unlock internet access on a laptop or tablet.

 ### For Router owners (hosts)
 * **Self-service router onbording: **Register router details (network name, block location,and coverage) and set custom hourly or data pricing through a web dashboard

 * **Automated access control and wallet: **Automatically disconnect users when their paid sessions expires and track real time earnings for easy mobile money withdrawal.

 ---

 ## System User Flow

 ```text
    [STUDENT CONNECTS TO HOST WIFI (OPEN NETWORK)]
                        |
                        |
    [BROWSER AUTO-REDIRECTS TO CAPTIVE PORTAL WEBSITE]
                        |
                        |
    [SELECT PACKAGE (e.g, 500 TZS for 2 hours)]
                        |
                        |
             [PAY VIA MOBILE MONEY]
                        |
                        |
    [BACKEND VERIFIES PAYMENT AND GENERATE VOUCHER WHITELESS MAC]
                        |
                        |
    [TIME/DATA EXPIRES --- AUTO-DISCONNECTS USER]
```                        

                                                                            

