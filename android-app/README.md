# Falconova Sales - Android app

A native Android wrapper (WebView) for **https://sales.falconova.com/admin**.

## Features
- Loads the admin panel and keeps the login session (persistent cookies).
- **File uploads** (attachments, avatars) via the native file picker.
- **File downloads** (invoices/PDFs/exports) via Android's Download Manager, with notification.
- **Pull-to-refresh** and a top progress bar.
- Hardware **back button** navigates web history, then exits.
- External links (other domains, `mailto:`, `tel:`) open in the appropriate app.
- **Offline / error screen** with a Retry button.
- HTTPS-only (cleartext disabled) for security.

## Requirements
- Android Studio (Hedgehog 2023.1.1 or newer)
- JDK 17 (bundled with recent Android Studio)
- Min Android 8.0 (API 26), targets Android 14 (API 34)

## Build & run (recommended: Android Studio)
1. Open Android Studio → **Open** → select this `android-app` folder.
2. Let it sync Gradle (it downloads Gradle 8.2 and the Android SDK components automatically; it also generates the Gradle wrapper JAR).
3. Plug in a device (USB debugging on) or start an emulator.
4. Click **Run ▶**. The app installs and opens `sales.falconova.com/admin`.

## Build an installable APK
- Android Studio → **Build → Build Bundle(s)/APK(s) → Build APK(s)**.
- Output: `app/build/outputs/apk/debug/app-debug.apk` — copy to a phone and install (allow "install from unknown sources").

## Release build (signed, for Play Store / distribution)
1. **Build → Generate Signed Bundle / APK** → choose APK or Android App Bundle.
2. Create/select a keystore, fill in the signing info.
3. Choose the `release` build variant. Output goes to `app/build/outputs/`.

## Command line (if you have the Android SDK + Gradle installed)
```
cd android-app
gradle wrapper          # first time only, creates ./gradlew
./gradlew assembleDebug  # or: gradlew.bat assembleDebug  on Windows
```

## Branding: app icon + logo

### 1. App icon (the circular red falcon)
Use Android Studio's built-in generator — it creates every density and the
adaptive icon correctly:
1. Save your falcon icon as a PNG (square, e.g. 1024×1024) — call it `falcon.png`.
2. In Android Studio, right-click the `app/src/main/res` folder →
   **New → Image Asset**.
3. Icon Type: **Launcher Icons (Adaptive and Legacy)**.
4. Foreground Layer → **Image** → select your `falcon.png`. Adjust the resize
   slider so the falcon sits nicely in the circle.
5. Background Layer → set **Color** to white (`#FFFFFF`) to match your icon,
   or pick your brand color.
6. Click **Next → Finish**. It overwrites the placeholder `ic_launcher` files.

### 2. Icon + splash from ONE image (recommended)
The launcher icon AND the splash screen both use `@drawable/falcon_icon`, so you
only manage a single image:
1. Save the falcon image as a PNG named **`falcon_icon.png`**.
2. Put it in: `app/src/main/res/drawable-nodpi/falcon_icon.png`
   (create the `drawable-nodpi` folder if it doesn't exist).
3. **Delete** the placeholder `app/src/main/res/drawable/falcon_icon.xml`
   (otherwise you'll get a "duplicate resource" build error).

That's it — the adaptive icon (inset into the safe zone, black background) and the
black splash screen both render your falcon. Splash background/duration are in
`res/values/themes.xml` (`Theme.Falconova.Splash`) and `SplashActivity.kt`.

## Customization
- **Start URL / allowed host:** `app/src/main/java/com/falconova/sales/MainActivity.kt` (`startUrl`, `allowedHost`).
- **App name:** `app/src/main/res/values/strings.xml` (`app_name`).
- **Splash duration:** `SplashActivity.kt` (`splashDurationMs`).
- **Colors:** `res/values/colors.xml`.
