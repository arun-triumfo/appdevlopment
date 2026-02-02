# Quick Fix for Network Errors 🚀

## Immediate Steps

### 1. Find Your IP Address
**Windows:**
```powershell
ipconfig
```
Look for "IPv4 Address" - example: `192.168.1.100`

**Mac/Linux:**
```bash
ifconfig
# or
ip addr
```

### 2. Update Config File
Edit `myExpoApp/config/api.ts`:
```typescript
const LOCAL_IP = '192.168.1.100'; // ← Change to YOUR IP
```

### 3. Start Laravel Server Correctly
```bash
cd grocery-api
php artisan serve --host=0.0.0.0 --port=8000
```

**Important:** Use `--host=0.0.0.0` to allow connections from network!

### 4. Restart React Native App
```bash
cd myExpoApp
npm start
# Press 'r' to reload or restart the app
```

## Platform URLs (Auto-detected)

- ✅ **Android Emulator**: `http://10.0.2.2:8000/api/v1` (works automatically)
- ✅ **iOS Simulator**: `http://localhost:8000/api/v1` (works automatically)  
- ⚠️ **Physical Device**: `http://YOUR_IP:8000/api/v1` (update LOCAL_IP)

## Test Credentials

- Email: `customer@example.com`
- Password: `password123`

## Still Not Working?

1. **Check console logs** - Look for "🚀 API Base URL" message
2. **Verify Laravel is running** - Check terminal
3. **Test API in browser**: `http://127.0.0.1:8000/api/v1/categories`
4. **Check firewall** - Allow port 8000
5. **Same WiFi** - Phone and computer must be on same network

---

**The app now auto-detects your platform and uses the correct URL!**
