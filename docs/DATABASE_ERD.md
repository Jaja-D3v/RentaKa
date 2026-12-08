# RentSpace ERD
```mermaid
erDiagram
 USERS ||--o{ LANDLORD_MEMBERSHIPS : belongs_to
 LANDLORDS ||--o{ PROPERTIES : owns
 PROPERTIES ||--o{ APARTMENT_UNITS : contains
 APARTMENT_UNITS ||--o| APARTMENT_LISTINGS : publishes
 APARTMENT_UNITS ||--o{ LEASES : assigned_by
 LEASES ||--o{ INVOICES : bills
 PAYMENTS ||--o{ PAYMENT_ALLOCATIONS : allocates
 INVOICES ||--o{ PAYMENT_ALLOCATIONS : receives
```
