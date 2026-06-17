# UML Documentation - Cinema Express

Dokumen ini berisi pemodelan sistem Cinema Express menggunakan sintaks PlantUML. Diagram direpresentasikan dalam bentuk kode sumber (source code) PlantUML.

## 1. USE CASE DIAGRAM

```plantuml
@startuml
title Use Case Diagram - Cinema Express
left to right direction

actor Customer as C
actor Cashier as CH
actor "Branch Manager" as BM
actor Owner as O
actor "Super Admin" as SA

rectangle "Cinema Express System" {
    
    ' Customer Use Cases
    usecase "Register & Login" as UC_Auth
    usecase "View Movies & Schedules" as UC_ViewSchedule
    usecase "Book Ticket" as UC_BookTicket
    usecase "Select Seat" as UC_SelectSeat
    usecase "Apply Voucher" as UC_ApplyVoucher
    usecase "Make Payment" as UC_Payment
    usecase "Download E-Ticket" as UC_DownloadTicket
    
    ' Cashier Use Cases
    usecase "Scan QR Ticket" as UC_ScanQR
    usecase "Validate Ticket" as UC_Validate
    usecase "View Scan History" as UC_CashierHistory
    
    ' Branch Manager Use Cases
    usecase "Manage Schedules" as UC_ManageSchedule
    usecase "Manage Studios & Seats" as UC_ManageStudio
    usecase "Manage Local Promotions" as UC_ManagePromo
    
    ' Owner Use Cases
    usecase "View Analytics Dashboard" as UC_Analytics
    usecase "View Sales Reports" as UC_Report
    
    ' Super Admin Use Cases
    usecase "Manage Master Data (Movies, Cities)" as UC_MasterData
    usecase "Manage Users & Roles" as UC_ManageUsers
    usecase "View Audit Logs" as UC_AuditLog
    
    ' Includes & Extends
    UC_BookTicket .> UC_SelectSeat : <<include>>
    UC_BookTicket .> UC_Payment : <<include>>
    UC_ApplyVoucher .> UC_Payment : <<extend>>
    UC_ScanQR .> UC_Validate : <<include>>
}

' Actor Relationships (Generalization)
SA -|> O
SA -|> BM
SA -|> CH

' Connect Actors to Use Cases
C --> UC_Auth
C --> UC_ViewSchedule
C --> UC_BookTicket
C --> UC_DownloadTicket

CH --> UC_ScanQR
CH --> UC_CashierHistory

BM --> UC_ManageSchedule
BM --> UC_ManageStudio
BM --> UC_ManagePromo

O --> UC_Analytics
O --> UC_Report

SA --> UC_MasterData
SA --> UC_ManageUsers
SA --> UC_AuditLog

@enduml
```

## 2. ACTIVITY DIAGRAM (Booking & Payment Flow)

```plantuml
@startuml
title Activity Diagram - Booking & Payment Flow

|Customer|
start
:Login/Open App;
:Select Movie;
:Select Cinema & Schedule;
:View Seat Map;

|System|
:Check Seat Availability;
if (Seats Available?) then (Yes)
else (No)
    |Customer|
    :Show Error Message;
    stop
endif

|Customer|
:Select Seat(s);

|System|
:Lock Seats (10 minutes);
:Generate Pending Booking;

|Customer|
:Checkout & Review;
if (Have Voucher?) then (Yes)
    :Input Voucher Code;
    |System|
    :Validate & Calculate Discount;
else (No)
endif

|Customer|
:Proceed to Payment;

|Midtrans|
:Generate Snap Token;
:Show Payment UI;

|Customer|
:Perform Payment;

|Midtrans|
if (Payment Success?) then (Yes)
    :Send Webhook (Settlement);
    |System|
    :Update Booking Status;
    :Generate QR Code;
    :Generate PDF E-Ticket;
    |Customer|
    :View/Download E-Ticket;
else (No)
    |Midtrans|
    :Send Webhook (Failed/Expired);
    |System|
    :Release Seat Locks;
    :Update Booking Status (Failed);
    |Customer|
    :Show Payment Failed;
endif

stop
@enduml
```

## 3. SEQUENCE DIAGRAM

### a) Booking Flow (Customer → System → Midtrans)

```plantuml
@startuml
title Sequence Diagram - Booking Flow

actor Customer as C
participant "Web UI" as UI
participant "BookingController" as Ctrl
participant "BookingService" as Svc
database "Database" as DB
participant "Midtrans" as Payment

C -> UI : Select Movie, Cinema, Schedule
UI -> Ctrl : GET /booking/seats
Ctrl -> Svc : getAvailableSeats()
Svc -> DB : Query available seats
DB --> Svc : Seat data
Svc --> Ctrl : Seat data
Ctrl --> UI : Show Seat Map

C -> UI : Select Seats & Checkout
UI -> Ctrl : POST /booking/lock-seats
Ctrl -> Svc : initBooking(user_id, schedule_id, seats)
Svc -> DB : BEGIN TRANSACTION
Svc -> DB : SELECT FOR UPDATE (check availability)
Svc -> DB : Insert Booking (Pending)
Svc -> DB : Insert BookingSeats (Locked)
Svc -> DB : COMMIT
Svc --> Ctrl : Booking ID & Amount
Ctrl --> UI : Checkout Page

C -> UI : Pay Now
UI -> Ctrl : POST /payment/pay
Ctrl -> Svc : initiatePayment(booking_id)
Svc -> Payment : Request Snap Token (API Call)
Payment --> Svc : Token
Svc --> Ctrl : Payment UI URL/Token
Ctrl --> UI : Display Midtrans UI

C -> Payment : Input Payment Details
Payment --> C : Payment Success (Pending Webhook)

== Asynchronous Webhook ==
Payment -> Ctrl : POST Webhook (Settlement)
Ctrl -> Svc : handleWebhook(payload)
Svc -> Svc : Verify Signature
Svc -> DB : Update Payment & Booking Status
Svc -> DB : Trigger Ticket Generation
@enduml
```

### b) QR Ticket Validation (Cashier → System → Database)

```plantuml
@startuml
title Sequence Diagram - QR Ticket Validation

actor Cashier as C
participant "Scanner UI" as UI
participant "ScanController" as Ctrl
participant "TicketService" as Svc
database "Database" as DB

C -> UI : Open Scanner Page
C -> UI : Scan Customer QR Code
UI -> Ctrl : POST /cashier/scan (qr_data)
Ctrl -> Svc : validateTicket(qr_data)

Svc -> Svc : Decode QR Data
Svc -> DB : Query Ticket by Ticket Number
DB --> Svc : Ticket Record

alt Ticket Not Found
    Svc --> Ctrl : Error (Invalid Ticket)
    Ctrl --> UI : Show Red Cross / Invalid
else Ticket Found
    Svc -> Svc : Verify Hash Token
    alt Hash Mismatch
        Svc --> Ctrl : Error (Fake Ticket)
        Ctrl --> UI : Show Fake Ticket Warning
    else Hash Valid
        alt Ticket Already Used
            Svc --> Ctrl : Error (Already Scanned)
            Ctrl --> UI : Show Warning (Used)
        else Valid and Unused
            Svc -> DB : Update Ticket Status (Used)
            Svc --> Ctrl : Success & Ticket Details
            Ctrl --> UI : Show Green Check & Seat Detail
        end
    end
end
@enduml
```

## 4. CLASS DIAGRAM

```plantuml
@startuml
title Class Diagram - Cinema Express Core
left to right direction

class User {
  +id: bigint
  +email: string
  +password: string
  +register()
  +login()
}

class Role {
  +id: bigint
  +name: string
}

class Movie {
  +id: bigint
  +title: string
  +duration: int
  +status: enum
  +getNowPlaying()
}

class Cinema {
  +id: bigint
  +name: string
  +address: text
}

class Studio {
  +id: bigint
  +name: string
  +type: enum
  +capacity: int
}

class Seat {
  +id: bigint
  +row: string
  +number: int
  +status: enum
}

class Schedule {
  +id: bigint
  +date: date
  +start_time: time
  +end_time: time
  +price: decimal
  +checkOverlap()
}

class Booking {
  +id: bigint
  +booking_code: string
  +total_amount: decimal
  +status: enum
  +checkout()
}

class Payment {
  +id: bigint
  +transaction_id: string
  +amount: decimal
  +status: enum
  +pay()
}

class Ticket {
  +id: bigint
  +ticket_number: string
  +qr_code_path: string
  +status: enum
  +generatePDF()
}

class Voucher {
  +id: bigint
  +code: string
  +discount_amount: decimal
  +validate()
}

' Relationships
User "1" -- "many" Booking : makes >
User "many" -- "many" Role : has >
Movie "1" -- "many" Schedule : shown in >
Cinema "1" -- "many" Studio : contains >
Studio "1" -- "many" Seat : has >
Studio "1" -- "many" Schedule : hosts >
Schedule "1" -- "many" Booking : for >
Booking "1" -- "many" Seat : reserves >
Booking "1" -- "0..1" Payment : requires >
Booking "1" -- "many" Ticket : generates >
Booking "many" -- "0..1" Voucher : uses >

@enduml
```
