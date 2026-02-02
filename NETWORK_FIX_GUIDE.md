# Network Error Fix Guide 🔧

## Problem
Getting `AxiosError: Network Error` when trying to connect to Laravel API from React Native app.

## Solution

The issue is that React Native apps can't use `127.0.0.1` or `localhost` to connect to your development server. Each platform requires a different URL.

### Quick Fix Steps

1. **Find Your Computer's IP Address**
   - **Windows**: Open PowerShell and run `ipconfig`
   - Look for "IPv4 Address" under your active network adapter
   - Example: `192.168.1.100`
   
   - **Mac/Linux**: Open Terminal and run `ifconfig` or `ip addr`
   - Look for your network interface (usually `en0` or `wlan0`)
   - Example: `192.168.1.100`

2. **Update API Configuration**

   Edit `myExpoApp/config/api.ts`:
   
   ```typescript
   const LOCAL_IP = '192.168.1.100'; // CHANGE THIS to your IP
   ```

3. **Choose the Right URL Based on Your Setup**

   **For Android Emulator:**
   - Already configured: `http://10.0.2.2:8000/api/v1`
   - This should work automatically

   **For iOS Simulator:**
   - Already configured: `http://localhost:8000/api/v1`
   - This should work automatically

   **For Physical Device (Android/iOS):**
   - Update `LOCAL_IP` in `config/api.ts` to your computer's IP
   - Uncomment the physical device return statement in `getApiBaseUrl()`
   - Make sure phone and computer are on the same WiFi network

4. **Start Laravel Server with Host Binding**

   ```bash
   cd grocery-api
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   
   The `--host=0.0.0.0` allows connections from any IP address.

5. **Check Firewall**

   - Make sure Windows Firewall allows connections on port 8000
   - Or temporarily disable firewall to test

## Platform-Specific URLs

| Platform | URL | Notes |
|----------|-----|-------|
| Android Emulator | `http://10.0.2.2:8000/api/v1` | ✅ Already configured |
| iOS Simulator | `http://localhost:8000/api/v1` | ✅ Already configured |
| Physical Device | `http://YOUR_IP:8000/api/v1` | ⚠️ Update LOCAL_IP |

## Testing

1. **Check if Laravel is running:**
   ```bash
   curl http://127.0.0.1:8000/api/v1/categories
   ```

2. **Check from your device's network:**
   ```bash
   curl http://YOUR_IP:8000/api/v1/categories
   ```

3. **In React Native app:**
   - Check console logs for "API Base URL"
   - Verify it matches your platform
   - Try login again

## Common Issues

### Issue: Still getting network error on Android Emulator
**Solution:** Make sure Laravel is running with `--host=0.0.0.0`

### Issue: Works on emulator but not physical device
**Solution:** 
1. Update `LOCAL_IP` in `config/api.ts`
2. Ensure phone and computer are on same WiFi
3. Check firewall settings

### Issue: CORS errors
**Solution:** CORS is already configured in Laravel, but if you still see errors:
- Check `grocery-api/config/cors.php`
- Make sure `allowed_origins` includes `*` or your specific origin

### Issue: Connection timeout
**Solution:**
- Check if Laravel server is actually running
- Verify port 8000 is not blocked
- Try accessing API from browser: `http://YOUR_IP:8000/api/v1/categories`

## Debugging

The app now logs helpful information:
- API Base URL being used
- Platform detected
- Network error details

Check your React Native console/logs to see these messages.

## Alternative: Use ngrok (For Testing)

If you can't get local network working, use ngrok:

```bash
# Install ngrok
# Then run:
ngrok http 8000

# Use the ngrok URL in config/api.ts
```

---

**After making changes, restart your React Native app!**
