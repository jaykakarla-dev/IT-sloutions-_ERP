# Keep WebView JavaScript interfaces (none used here, but safe default).
-keepclassmembers class * {
    @android.webkit.JavascriptInterface <methods>;
}
