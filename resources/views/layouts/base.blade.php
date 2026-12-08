<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CourtEase — Smart Sports Arena Booking')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        navy: {
                            950: '#050914',
                            900: '#070D19',
                            850: '#0B1324',
                            800: '#0F192E',
                            700: '#162442',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('head')

    <style>
        body {
            background-color: #070D19;
            color: #F8FAFC;
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #070D19; }
        ::-webkit-scrollbar-thumb { background: #1E293B; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="min-h-screen antialiased selection:bg-lime-400 selection:text-navy-950">
    @yield('layout')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }

            @if(session('success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: @json(session('success')),
                    showConfirmButton: false,
                    timer: 3800,
                    timerProgressBar: true,
                    background: '#0F192E',
                    color: '#F8FAFC',
                    iconColor: '#A3E635',
                });
            @endif

            @if(session('info'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: @json(session('info')),
                    showConfirmButton: false,
                    timer: 3800,
                    background: '#0F192E',
                    color: '#F8FAFC',
                    iconColor: '#38BDF8',
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: @json($errors->first()),
                    showConfirmButton: false,
                    timer: 4500,
                    background: '#0F192E',
                    color: '#F8FAFC',
                    iconColor: '#FB7185',
                });
            @endif
        });

        function confirmAction(formId, title, text, confirmText = 'Ya, Lanjutkan', icon = 'warning') {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#A3E635',
                cancelButtonColor: '#334155',
                confirmButtonText: `<span style="color:#050914;font-weight:700">${confirmText}</span>`,
                cancelButtonText: 'Batal',
                background: '#0F192E',
                color: '#F8FAFC',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
