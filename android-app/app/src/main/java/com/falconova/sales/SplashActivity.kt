package com.falconova.sales

import android.animation.Animator
import android.animation.ObjectAnimator
import android.animation.PropertyValuesHolder
import android.animation.ValueAnimator
import android.content.Intent
import android.os.Bundle
import android.os.Handler
import android.os.Looper
import android.provider.Settings
import android.view.View
import android.view.animation.AccelerateInterpolator
import android.view.animation.DecelerateInterpolator
import android.view.animation.LinearInterpolator
import android.view.animation.PathInterpolator
import android.widget.ImageView
import android.widget.TextView
import androidx.appcompat.app.AppCompatActivity
import androidx.core.splashscreen.SplashScreen.Companion.installSplashScreen

class SplashActivity : AppCompatActivity() {

    private val displayDurationMs = 1800L
    private val reducedMotionDurationMs = 350L
    private val handler = Handler(Looper.getMainLooper())
    private val runningAnimators = mutableListOf<Animator>()
    private val enterInterpolator = PathInterpolator(0.16f, 0.8f, 0.24f, 1f)
    private var proceeded = false
    private var exiting = false

    override fun onCreate(savedInstanceState: Bundle?) {
        val systemSplash = installSplashScreen()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_splash)

        val root = findViewById<View>(R.id.splashRoot)
        val content = findViewById<View>(R.id.splashContent)
        val sweep = findViewById<View>(R.id.splashSweep)
        val glow = findViewById<View>(R.id.logoGlow)
        val ring1 = findViewById<View>(R.id.pulseRing1)
        val ring2 = findViewById<View>(R.id.pulseRing2)
        val logo = findViewById<ImageView>(R.id.splashLogo)
        val title = findViewById<TextView>(R.id.splashTitle)
        val accent = findViewById<View>(R.id.splashAccent)
        val tagline = findViewById<TextView>(R.id.splashTagline)

        if (animationsDisabled()) {
            handler.postDelayed({ goToApp() }, reducedMotionDurationMs)
            return
        }

        systemSplash.setOnExitAnimationListener { provider ->
            provider.view.animate()
                .alpha(0f)
                .scaleX(1.04f)
                .scaleY(1.04f)
                .setDuration(220)
                .setInterpolator(AccelerateInterpolator())
                .withEndAction(provider::remove)
                .start()
        }

        val density = resources.displayMetrics.density
        sweep.alpha = 0f
        sweep.scaleX = 0.88f
        sweep.scaleY = 0.88f
        glow.alpha = 0f
        glow.scaleX = 0.72f
        glow.scaleY = 0.72f
        ring1.alpha = 0f
        ring2.alpha = 0f
        logo.alpha = 0f
        logo.scaleX = 0.68f
        logo.scaleY = 0.68f
        logo.rotation = -9f
        logo.translationY = 8f * density
        title.alpha = 0f
        title.translationY = 18f * density
        title.letterSpacing = 0.02f
        accent.alpha = 0f
        accent.scaleX = 0f
        tagline.alpha = 0f
        tagline.translationY = 12f * density
        tagline.letterSpacing = 0.10f

        animate(
            sweep,
            0,
            displayDurationMs,
            LinearInterpolator(),
            PropertyValuesHolder.ofFloat(View.ALPHA, 0f, 0.75f),
            PropertyValuesHolder.ofFloat(View.SCALE_X, 0.88f, 1.05f),
            PropertyValuesHolder.ofFloat(View.SCALE_Y, 0.88f, 1.05f),
            PropertyValuesHolder.ofFloat(View.ROTATION, -40f, 210f)
        )
        animate(
            glow,
            60,
            620,
            enterInterpolator,
            PropertyValuesHolder.ofFloat(View.ALPHA, 0f, 0.92f),
            PropertyValuesHolder.ofFloat(View.SCALE_X, 0.72f, 1f),
            PropertyValuesHolder.ofFloat(View.SCALE_Y, 0.72f, 1f)
        )
        animate(
            logo,
            100,
            520,
            enterInterpolator,
            PropertyValuesHolder.ofFloat(View.ALPHA, 0f, 1f),
            PropertyValuesHolder.ofFloat(View.SCALE_X, 0.68f, 1f),
            PropertyValuesHolder.ofFloat(View.SCALE_Y, 0.68f, 1f),
            PropertyValuesHolder.ofFloat(View.ROTATION, -9f, 0f),
            PropertyValuesHolder.ofFloat(View.TRANSLATION_Y, 8f * density, 0f)
        )
        startRingPulse(ring1, 180)
        startRingPulse(ring2, 680)
        startLogoFloat(logo, density)
        animateText(title, 470, 430, 0f)
        animateLetterSpacing(title, 0.02f, 0.14f, 470, 500)
        animate(
            accent,
            720,
            340,
            enterInterpolator,
            PropertyValuesHolder.ofFloat(View.ALPHA, 0f, 1f),
            PropertyValuesHolder.ofFloat(View.SCALE_X, 0f, 1f)
        )
        animateText(tagline, 800, 420, 0f)
        animateLetterSpacing(tagline, 0.10f, 0.28f, 800, 520)

        handler.postDelayed({ exit(root, content) }, displayDurationMs)
    }

    private fun animateText(view: TextView, delay: Long, duration: Long, endY: Float) {
        animate(
            view,
            delay,
            duration,
            DecelerateInterpolator(),
            PropertyValuesHolder.ofFloat(View.ALPHA, 0f, 1f),
            PropertyValuesHolder.ofFloat(View.TRANSLATION_Y, view.translationY, endY)
        )
    }

    private fun startRingPulse(view: View, delay: Long) {
        view.scaleX = 0.62f
        view.scaleY = 0.62f
        animate(
            view,
            delay,
            1050,
            DecelerateInterpolator(),
            PropertyValuesHolder.ofFloat(View.SCALE_X, 0.62f, 1.75f),
            PropertyValuesHolder.ofFloat(View.SCALE_Y, 0.62f, 1.75f),
            PropertyValuesHolder.ofFloat(View.ALPHA, 0.62f, 0f)
        )
    }

    private fun startLogoFloat(logo: View, density: Float) {
        track(
            ObjectAnimator.ofFloat(logo, View.TRANSLATION_Y, 0f, -5f * density).apply {
                startDelay = 680
                duration = 650
                interpolator = DecelerateInterpolator()
                repeatCount = 1
                repeatMode = ObjectAnimator.REVERSE
            }
        )
    }

    private fun animateLetterSpacing(
        view: TextView,
        from: Float,
        to: Float,
        delay: Long,
        durationMs: Long
    ) {
        track(
            ValueAnimator.ofFloat(from, to).apply {
                startDelay = delay
                duration = durationMs
                interpolator = DecelerateInterpolator()
                addUpdateListener { view.letterSpacing = it.animatedValue as Float }
            }
        )
    }

    private fun animate(
        view: View,
        delay: Long,
        durationMs: Long,
        interpolator: android.animation.TimeInterpolator,
        vararg values: PropertyValuesHolder
    ) {
        track(
            ObjectAnimator.ofPropertyValuesHolder(view, *values).apply {
                startDelay = delay
                duration = durationMs
                this.interpolator = interpolator
            }
        )
    }

    private fun track(animator: Animator) {
        runningAnimators += animator
        animator.start()
    }

    private fun exit(root: View, content: View) {
        if (exiting || proceeded) return
        exiting = true
        runningAnimators.forEach { it.cancel() }
        runningAnimators.clear()

        content.animate()
            .alpha(0f)
            .scaleX(1.035f)
            .scaleY(1.035f)
            .translationY(-6f * resources.displayMetrics.density)
            .setDuration(260)
            .setInterpolator(AccelerateInterpolator())
            .start()
        root.animate()
            .alpha(0f)
            .setStartDelay(40)
            .setDuration(280)
            .withEndAction { goToApp() }
            .start()
    }

    private fun goToApp() {
        if (proceeded) return
        proceeded = true
        startActivity(Intent(this, MainActivity::class.java))
        finish()
        overridePendingTransition(android.R.anim.fade_in, android.R.anim.fade_out)
    }

    private fun animationsDisabled(): Boolean {
        return try {
            Settings.Global.getFloat(
                contentResolver,
                Settings.Global.ANIMATOR_DURATION_SCALE,
                1f
            ) == 0f
        } catch (_: Exception) {
            false
        }
    }

    override fun onDestroy() {
        handler.removeCallbacksAndMessages(null)
        runningAnimators.forEach { it.cancel() }
        runningAnimators.clear()
        super.onDestroy()
    }
}
