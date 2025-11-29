# How to Access the Application

Since your folder is named **"Hotel Management"** (with a space), use one of these URLs:

## Option 1: Direct Access (Recommended)
```
http://localhost/Hotel%20Management/public/
```
or
```
http://localhost/Hotel Management/public/
```

## Option 2: Root Redirect
```
http://localhost/Hotel%20Management/
```
This will automatically redirect to `public/`

## Important Notes:
- `%20` is the URL encoding for a space character
- Some browsers automatically convert spaces to `%20`
- If you get a 404, make sure:
  1. Apache is running
  2. The folder name matches exactly (including the space)
  3. You're using the correct URL format

## Test URLs:
- Homepage: `http://localhost/Hotel%20Management/public/`
- Admin Login: `http://localhost/Hotel%20Management/public/admin/login.php`
- Diagnostic: `http://localhost/Hotel%20Management/public/check.php`

