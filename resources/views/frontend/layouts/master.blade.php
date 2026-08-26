<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontend.layouts.header')

<!-- ==========================================
     PREMIUM GOOGLE TRANSLATE BUTTON CSS
=========================================== -->
<style>
    /* 1. Force body to stay at top and hide Google's Top Banner */
    body { top: 0 !important; position: static !important; }
    .skiptranslate iframe { display: none !important; }
    #goog-gt-tt, .goog-te-balloon-frame { display: none !important; }
    .goog-text-highlight { background-color: transparent !important; box-shadow: none !important; }

    /* 2. Custom Button Wrapper */
    .custom-translate-btn {
        position: relative;
        display: flex;
        align-items: center;
        background-color: transparent !important;
        padding: 2px 12px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        transition: all 0.3s ease;
    }

    .custom-translate-btn i {
        color: white;
        margin-right: 5px;
        font-size: 1rem;
    }

    /* 3. KILL GOOGLE'S WHITE BACKGROUND (The Main Fix) */
    .goog-te-gadget-simple {
        background-color: transparent !important;
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* 4. The actual Select Box (Dropdown) */
    .goog-te-combo {
        background-color: transparent !important;
        background: transparent !important;
        color: #ffffff !important;
        border: none !important;
        outline: none !important;
        font-weight: 500 !important;
        font-size: 0.85rem !important;
        cursor: pointer;
        /* Default Dropdown Arrow हटाएर सफा बनाउन (Optional) */
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    /* 5. Dropdown भित्र क्लिक गर्दा खुल्ने अप्सनहरु (कालो अक्षर, सेतो ब्याकग्राउन्ड) */
    .goog-te-combo option {
        color: #1e293b !important;
        background-color: #ffffff !important;
    }

    /* 6. Hide Google Logo & Extra Text */
    .goog-te-gadget-simple img,
    .goog-te-gadget-simple span[style*="border-left"] {
        display: none !important;
    }
</style>
</head>
<body>

    <!-- Navbar र Topbar यहाँबाट आउँछ -->
    @include('frontend.layouts.nav')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('frontend.layouts.footer')

    <!-- Google Translate Script -->
   <script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,ne',
            // layout SIMPLE राख्दा बटन बनाउन सजिलो हुन्छ
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
