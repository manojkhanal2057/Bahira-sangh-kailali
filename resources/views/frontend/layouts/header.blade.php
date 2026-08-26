@php
    $profile = \Modules\Setting\Entities\CompanyProfile::first();
@endphp
<!DOCTYPE html>
<html lang="ne">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title -->
<title>@yield('title') {{ strip_tags($profile->company_name) }} | बहिरा संघ कैलाली | Bahira Sangh Kailali | Deaf Association Kailali</title>

    <!-- Primary Meta Tags -->
    <meta name="title" content="बहिरा संघ कैलाली | Bahira Sangh Kailali | Deaf Association Kailali">
    <meta name="description" content="बहिरा संघ कैलाली (Bahira Sangh Kailali) is a community-driven organization in Dhangadhi, Kailali, Nepal, supporting deaf people through education, advocacy, awareness, and empowerment.">
    <meta name="keywords" content="बहिरा संघ कैलाली, Bahira Sangh Kailali, Deaf Association Kailali, Dhangadhi Kailali, deaf community Nepal, hearing-impaired support, deaf education Nepal, disability rights, deaf empowerment, inclusive community, deaf awareness programs">
    <meta name="author" content="बहिरा संघ कैलाली | Bahira Sangh Kailali">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="बहिरा संघ कैलाली | Bahira Sangh Kailali | Deaf Association Kailali">
    <meta property="og:description" content="Official website of बहिरा संघ कैलाली (Bahira Sangh Kailali) – supporting education, advocacy, and empowerment for the deaf community in Kailali, Nepal.">
    <meta property="og:image" content="{{ asset('upload/images/settings/'.$profile['logo']) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="बहिरा संघ कैलाली | Bahira Sangh Kailali">

    <!-- Twitter Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="बहिरा संघ कैलाली | Bahira Sangh Kailali | Deaf Association Kailali">
    <meta name="twitter:description" content="A community organization in Kailali, Nepal, empowering the deaf community through education, advocacy, and inclusion.">
    <meta name="twitter:image" content="{{ asset('upload/images/settings/'.$profile['logo']) }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('upload/images/settings/'.$profile['favicon']) }}" type="image/x-icon">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "बहिरा संघ कैलाली | Bahira Sangh Kailali",
      "alternateName": "Deaf Association Kailali",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('upload/images/settings/'.$profile['logo']) }}",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+9779868585335",
        "contactType": "Customer Support",
        "email": "info@bahirasangkailali.com",
        "areaServed": "NP",
        "availableLanguage": ["ne", "en"]
      },
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Dhangadhi",
        "addressLocality": "Kailali",
        "addressRegion": "Sudurpashchim Province",
        "postalCode": "10900",
        "addressCountry": "NP"
      },
      "sameAs": [
        "https://www.facebook.com/yourpage",
        "https://twitter.com/yourpage"
      ]
    }
    </script>

    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
