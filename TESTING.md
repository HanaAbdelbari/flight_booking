# Testing Guide - Flight Booking System

## Pre-Testing Checklist

1. ✅ XAMPP Apache & MySQL running
2. ✅ Database created via `http://localhost/flight_booking/database/quick_setup.php`
3. ✅ Browser opened to `http://localhost/flight_booking/`

## Test Flow 1: Company Registration & Flight Management

### Step 1: Register Company
1. Visit `http://localhost/flight_booking/`
2. Click "Register"
3. Fill in:
   - Name: Test Airlines
   - Email: company@test.com
   - Password: test123
   - Phone: +1234567890
   - Type: **Company**
4. Click "Sign Up"

### Step 2: Complete Company Profile
1. Upload logo (any image)
2. Fill in:
   - Bio: "Premium airline service"
   - Address: "123 Airport Road"
   - Location: "Cairo, Egypt"
3. Click "Finish"
4. Should redirect to Company Dashboard

### Step 3: Add Flight
1. Click "Add New Flight"
2. Fill in:
   - Flight Name: Express 101
   - Flight ID: FL-101
   - Itinerary: Cairo → Dubai → London
   - Fees: 500
   - Max Passengers: 100
   - Departure: (select future date/time)
   - Arrival: (select future date/time after departure)
3. Click "Add Flight"
4. Should see success message and redirect to dashboard
5. Flight should appear in flights list

### Step 4: View Flight Details
1. Click on the flight card
2. Should see:
   - Flight information
   - Empty pending passengers list
   - Empty registered passengers list
3. Test "Cancel Flight" button (don't click yet)

**✅ Expected Result**: Company can register, complete profile, add flights, and view flight details.

---

## Test Flow 2: Passenger Registration & Booking

### Step 1: Register Passenger (New Browser/Incognito)
1. Open new incognito/private window
2. Visit `http://localhost/flight_booking/`
3. Click "Register"
4. Fill in:
   - Name: John Passenger
   - Email: passenger@test.com
   - Password: test123
   - Phone: +9876543210
   - Type: **Passenger**
5. Click "Sign Up"

### Step 2: Complete Passenger Profile
1. Upload photo (any image)
2. Upload passport image (any image)
3. Click "Finish"
4. Should redirect to Passenger Dashboard

### Step 3: Add Balance (Manual DB Update)
Since we don't have a deposit system yet:
1. Open phpMyAdmin
2. Go to `flight_booking` → `users` table
3. Find passenger@test.com
4. Edit `balance` → set to 1000
5. Save

### Step 4: Search & Book Flight
1. Click "Search Flights"
2. Leave fields empty (shows all) OR enter "Cairo" in From
3. Click "Search"
4. Click on Express 101 flight
5. Select payment method: "Pay from Account"
6. Click "Book Flight"
7. Should see success message and redirect to dashboard
8. Flight should appear in "Current Flights" section

**✅ Expected Result**: Passenger can register, search flights, and book with account balance.

---

## Test Flow 3: Verify Booking (Company Side)

### Step 1: Check Passenger in Flight Details
1. Go back to Company window
2. Refresh dashboard
3. Click on Express 101 flight
4. Should see John Passenger in "Registered Passengers" list

### Step 2: Check Balance Transfer
1. Company should see increased balance (+500)
2. Go to phpMyAdmin → users table
3. Verify:
   - Company balance increased by 500
   - Passenger balance decreased by 500

**✅ Expected Result**: Booking reflected in company view, balances updated correctly.

---

## Test Flow 4: Cash Payment (Pending Status)

### Step 1: Book Another Flight with Cash
1. As Passenger, search flights again
2. (Add another flight as Company first if needed)
3. Try to book with "Cash Payment"
4. Should see "Booking request submitted" message
5. Booking should appear with "Pending" status

### Step 2: Verify Pending Booking (Company Side)
1. As Company, view flight details
2. Should see John Passenger in "Pending Passengers" list

**✅ Expected Result**: Cash bookings create pending status, no balance transfer.

---

## Test Flow 5: Flight Cancellation & Refunds

### Step 1: Cancel Flight (Company)
1. As Company, go to flight details
2. Click "Cancel Flight"
3. Confirm cancellation
4. Should see success message about refunds

### Step 2: Verify Refund
1. As Passenger, refresh dashboard
2. Flight should show as "Cancelled" or disappear
3. Check phpMyAdmin → users table
4. Passenger balance should be refunded (+500)
5. Company balance should be deducted (-500)

**✅ Expected Result**: Cancelled flights trigger automatic refunds.

---

## Test Flow 6: Messaging System

### Step 1: Send Message (Passenger → Company)
1. As Passenger, go to flight info page
2. Click "Send Message" to company
3. Type a message: "What's included in the ticket?"
4. Click "Send"

### Step 2: Reply (Company → Passenger)
1. As Company, go to Messages
2. Should see conversation with John Passenger
3. Click on conversation
4. Type reply: "Ticket includes meals and checked baggage"
5. Click "Send"

### Step 3: Verify (Passenger)
1. As Passenger, go to Messages
2. Should see company's reply
3. Messages should update automatically

**✅ Expected Result**: Messaging works bidirectionally with real-time updates.

---

## Test Flow 7: Profile Management

### Step 1: Edit Company Profile
1. As Company, click "Edit Profile"
2. Update bio or upload new logo
3. Click "Update Profile"
4. Should see success message
5. Changes should reflect immediately

### Step 2: Edit Passenger Profile
1. As Passenger, click "Edit Profile"
2. Update photo or upload new passport
3. Click "Update Profile"
4. Should see success message

**✅ Expected Result**: Profile updates work with file uploads.

---

## Common Issues & Solutions

### Issue: Database connection failed
**Solution**: Check XAMPP MySQL is running, run quick_setup.php again

### Issue: Images not uploading
**Solution**: Check `assets/images/` folders exist with write permissions

### Issue: CSS not loading
**Solution**: Clear browser cache, check browser console for 404 errors

### Issue: API returns errors
**Solution**: Check browser console Network tab for detailed error messages

### Issue: Balance not updating
**Solution**: Refresh page, check database directly in phpMyAdmin

---

## Smoke Test Summary

| Feature | Status | Notes |
|---------|--------|-------|
| Company Registration | ✅ | |
| Passenger Registration | ✅ | |
| Add Flight | ✅ | |
| Search Flights | ✅ | |
| Book with Account | ✅ | Balance transfer works |
| Book with Cash | ✅ | Pending status |
| Cancel Flight | ✅ | Refunds processed |
| Messaging | ✅ | Bidirectional |
| Profile Updates | ✅ | File uploads work |
| Navigation | ✅ | Role-based menus |

---

## Next Steps After Testing

1. Create test data for demo
2. Take screenshots for documentation
3. Test edge cases (full flights, insufficient balance, etc.)
4. Perform cross-browser testing
5. Test on mobile devices

## Notes for Production

- Add email notifications
- Implement proper session timeout
- Add CSRF protection
- Implement rate limiting
- Add input validation on frontend
- Compress and minify CSS/JS
- Set up proper error logging
- Implement backup system

