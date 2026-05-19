<!--begin::Fonts-->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
<!--end::Fonts-->
<!--begin::Page Vendor Stylesheets(used by this page)-->
<link href="{{ asset('metro/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet"
    type="text/css" />
<link href="{{ asset('metro/assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet"
    type="text/css" />
<!--end::Page Vendor Stylesheets-->
<!--begin::Global Stylesheets Bundle(used by all pages)-->
<link href="{{ asset('metro/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('metro/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
<!--end::Global Stylesheets Bundle-->
<link rel="shortcut icon" href="{{ asset('metro/assets/media/logos/favicon.ico') }}">

<style>
    /* ===== ASIDE-LOGO: Logo Classio tengah + tombol collapse kanan ===== */
    #kt_aside_logo {
        justify-content: center !important;
        align-items: center !important;
        position: relative !important;
        min-height: 80px;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    }

    /* Nama aplikasi (link wrapper) — di tengah */
    .aside-app-name {
        text-decoration: none !important;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 125%;
    }

    /* Logo Classio — besar dan tengah */
    .aside-classio-logo {
        height: 55px;
        width: auto;
        object-fit: contain;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .aside-app-name:hover .aside-classio-logo {
        opacity: 0.8;
        transform: scale(1.04);
    }

    /* Tombol toggle collapse — absolute di kanan */
    #kt_aside_toggle {
        position: absolute !important;
        right: 8px;
        top: 50%;
        transform: translateY(-50%) !important;
    }

    /* ===== LOGO DI FOOTER SIDEBAR (di bawah menu) ===== */
    #kt_aside_footer {
        border-top: 1px solid rgba(0, 0, 0, 0.08);
    }

    #kt_aside_footer .logo {
        /* Efek hover pada logo */
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    #kt_aside_footer .logo:hover {
        opacity: 0.8;
        transform: scale(1.03);
    }

    /* ===== NAVBAR LOGO CENTER ON MOBILE (saat sidebar jadi drawer) ===== */
    @media (max-width: 991.98px) {

        /* Buat header container jadi relative agar logo bisa absolute di tengah */
        #kt_header .container-fluid {
            position: relative;
        }

        /* Container logo di navbar: lepas dari flow, posisikan absolute di tengah */
        #kt_header .d-flex.align-items-center.flex-grow-1.flex-lg-grow-0 {
            position: absolute !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            flex-grow: 0 !important;
            pointer-events: none;
        }

        /* Biar logo tetap bisa diklik */
        #kt_header .d-flex.align-items-center.flex-grow-1.flex-lg-grow-0 a {
            pointer-events: auto;
        }

        /* Sembunyikan aside-logo (tombol collapse) di mobile karena tidak relevan */
        #kt_aside_logo {
            display: none !important;
        }
    }
</style>