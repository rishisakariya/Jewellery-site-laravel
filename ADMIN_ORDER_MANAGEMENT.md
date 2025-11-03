# Admin Order Management - Quick Guide

## Overview
Complete admin-side order management system to handle customer orders, payments, and order status updates.

## Access
- **URL**: `/admin/orders`
- **Required**: Admin role and authentication

## Features

### 📊 Dashboard Statistics
- **Total Orders** - Overall order count
- **Pending Orders** - Orders awaiting processing
- **Processing Orders** - Currently being processed
- **Total Revenue** - Sum of all paid orders

### 🔍 Search & Filters
Filter orders by:
- **Search**: Order number, customer name, email, phone
- **Order Status**: Pending, Processing, Shipped, Delivered, Cancelled
- **Payment Status**: Pending, Paid, Failed
- **Date Range**: From date to date

### 📋 Order Management

#### View All Orders (`/admin/orders`)
- List of all orders with pagination
- Quick view of order details
- Status badges for easy identification
- Export to CSV functionality

#### Order Details (`/admin/orders/{id}`)
Full order information including:
- Customer details
- Shipping address
- Order items with product details
- Payment information
- Order timeline

#### Update Order Status
Change order status to:
- **Pending** - Initial state
- **Processing** - Order is being prepared
- **Shipped** - Order dispatched
- **Delivered** - Order received by customer
- **Cancelled** - Order cancelled

#### Update Payment Status
Update payment status:
- **Pending** - Awaiting payment
- **Paid** - Payment received
- **Failed** - Payment failed

#### Add Internal Notes
- Add timestamped notes to orders
- Track internal communications
- Document special instructions

### 🗑️ Trash Management
- Soft delete orders
- View trashed orders (`/admin/orders/trashed`)
- Restore deleted orders
- Permanent deletion available

### 📤 Export Orders
- Export filtered orders to CSV
- Download order data for reporting
- Includes all order details

## Quick Actions

### From Order List
- 👁️ **View** - See full order details
- 🗑️ **Delete** - Move order to trash

### From Order Details
- ✉️ **Email Customer** - Direct email link
- 📞 **Call Customer** - Click-to-call phone link
- 📝 **Add Note** - Internal order notes
- 🔄 **Update Status** - Change order status
- 💳 **Update Payment** - Change payment status
- 🗑️ **Delete Order** - Move to trash

## Order Statuses

### Order Status Flow
```
Pending → Processing → Shipped → Delivered
         ↓
      Cancelled
```

### Payment Status
- **Pending**: Awaiting payment (COD orders)
- **Paid**: Payment confirmed (Razorpay/Online)
- **Failed**: Payment attempt failed

## CSV Export Fields
- Order Number
- Order Date
- Customer Name
- Email
- Phone
- Number of Items
- Subtotal
- Tax
- Shipping
- Total Amount
- Payment Method
- Payment Status
- Order Status

## Navigation
Access from admin sidebar:
- **Dashboard** → **Orders**

## Permissions
Only users with **admin role** can:
- View all orders
- Update order status
- Update payment status
- Add notes
- Delete/restore orders
- Export data

## API Endpoints

### Admin Order Routes
```php
GET    /admin/orders                        - List all orders
GET    /admin/orders/trashed                - View trashed orders
GET    /admin/orders/export                 - Export orders to CSV
GET    /admin/orders/{order}                - Show order details
PUT    /admin/orders/{order}/status         - Update order status
PUT    /admin/orders/{order}/payment-status - Update payment status
POST   /admin/orders/{order}/note           - Add order note
DELETE /admin/orders/{order}                - Delete order (soft delete)
POST   /admin/orders/{id}/restore           - Restore trashed order
```

## Tips

### Best Practices
1. **Update Status Promptly** - Keep customers informed
2. **Add Notes** - Document all important information
3. **Verify Payments** - Double-check COD orders
4. **Export Regularly** - Keep backup of order data
5. **Monitor Pending** - Review pending orders daily

### Common Workflows

#### Processing Online Order
1. Order placed → Status: Pending, Payment: Paid
2. Review order details
3. Update status to "Processing"
4. Prepare shipment
5. Update status to "Shipped"
6. Update status to "Delivered" when confirmed

#### Processing COD Order
1. Order placed → Status: Pending, Payment: Pending
2. Verify order details
3. Update status to "Processing"
4. Prepare shipment
5. Update status to "Shipped"
6. Upon delivery → Update Payment Status to "Paid"
7. Update Order Status to "Delivered"

#### Handling Cancellations
1. Customer requests cancellation
2. Add note with reason
3. Update status to "Cancelled"
4. Process refund (if paid via Razorpay)

## Notifications
Currently manual - consider adding:
- Email notifications for status changes
- SMS notifications for shipping updates
- Admin alerts for new orders
- Low stock alerts

## Future Enhancements
- [ ] Automatic email notifications
- [ ] SMS integration
- [ ] Order invoice generation (PDF)
- [ ] Bulk status updates
- [ ] Order analytics dashboard
- [ ] Shipment tracking integration
- [ ] Automated refund processing
- [ ] Customer order history timeline

## Support
For technical issues or feature requests, contact the development team.

---
**Last Updated**: October 2025
