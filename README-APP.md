# PosePerfect Mobile App

PosePerfect is now available as a Progressive Web App (PWA) that can be installed on mobile devices and desktops.

## 🚀 Installation

### Android (Chrome)
1. Open the website in Chrome browser
2. Tap the menu (three dots) → "Add to Home screen" or "Install app"
3. Tap "Install"
4. The app icon will appear on your home screen

### iOS (Safari)
1. Open the website in Safari browser
2. Tap the Share button (square with arrow)
3. Select "Add to Home Screen"
4. Tap "Add"
5. The app icon will appear on your home screen

### Desktop (Chrome/Edge)
1. Look for the install icon in the address bar
2. Click "Install" or use the menu
3. The app will open in its own window

## 📱 App Features

### Core Features
- ✅ **Offline Support** - Works without internet connection
- ✅ **Fast Loading** - Cached for instant access
- ✅ **Native Feel** - Full-screen app experience
- ✅ **AI Camera** - Smart auto-capture with face detection
- ✅ **Pose Guides** - Browse photography poses
- ✅ **Video Tutorials** - Learn from YouTube videos
- ✅ **Blog** - Read photography articles
- ✅ **Photo Gallery** - Save and manage your photos

### App-Specific Features
- **App Shortcuts** - Quick access to Camera, Poses, and Learn
- **Update Notifications** - Get notified when new versions are available
- **Offline Indicator** - Visual feedback when offline
- **Install Prompt** - Easy installation from the app

## 🔧 Technical Details

### PWA Components
- **manifest.json** - App configuration and metadata
- **service-worker.js** - Offline functionality and caching
- **app.js** - App-specific JavaScript

### Browser Support
- ✅ Chrome/Edge (Android & Desktop)
- ✅ Safari (iOS)
- ✅ Firefox (Desktop)
- ⚠️ Chrome (iOS) - Limited PWA support

### Offline Functionality
The service worker caches:
- App shell (HTML, CSS, JS)
- Static assets (icons, images)
- Critical pages (Home, Camera, etc.)

### Performance
- **First Load**: Normal website load time
- **Subsequent Loads**: Instant (from cache)
- **Offline**: Full functionality for cached pages

## 📦 Building Native Apps (Optional)

For native app distribution, you can use:

### Capacitor (Recommended)
```bash
npm install @capacitor/core @capacitor/cli
npx cap init
npx cap add android
npx cap add ios
npx cap sync
```

### Cordova
```bash
npm install -g cordova
cordova create poseperfect-app
cordova platform add android ios
```

## 🔄 Updates

The app automatically checks for updates when:
- User opens the app
- Service worker detects new version
- User manually refreshes

Users will see an update notification and can choose to update immediately or later.

## 📝 Notes

- The app requires HTTPS in production
- Camera features require device permissions
- Some features may be limited when offline
- iOS requires Safari for installation

## 🆘 Troubleshooting

### App won't install
- Ensure you're using a supported browser
- Check that the site is served over HTTPS
- Clear browser cache and try again

### Offline features not working
- Check service worker is registered (DevTools → Application → Service Workers)
- Verify cache is populated
- Clear cache and reinstall if needed

### Updates not showing
- Force refresh (Ctrl+Shift+R / Cmd+Shift+R)
- Clear app data and reinstall
- Check service worker status

## 📞 Support

For issues or questions, contact support or check the documentation.
