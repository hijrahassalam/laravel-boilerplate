@extends('layouts.app')

@section('body')
    @include('partials.sidebar')
    
    <div class="wrapper d-flex flex-column min-vh-100">
        @include('partials.header')
        
        @hasSection('breadcrumb')
        <div class="breadcrumb-wrapper">
            <div class="container-lg px-4">
                @yield('breadcrumb')
            </div>
        </div>
        @endif
        
        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                @yield('content')
            </div>
        </div>
        
        @include('partials.footer')
    </div>
@endsection

@push('scripts')
<script>
    const header = document.querySelector('header.header');
    
    document.addEventListener('scroll', () => {
        if (header) {
            header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
        }
    });
    
    // Enhanced theme switcher for Remix Icons
    (() => {
        const THEME_KEY = 'coreui-theme';
        const getStoredTheme = () => localStorage.getItem(THEME_KEY);
        const setStoredTheme = theme => localStorage.setItem(THEME_KEY, theme);
        
        const getPreferredTheme = () => {
            const storedTheme = getStoredTheme();
            if (storedTheme) {
                return storedTheme;
            }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        };
        
        const setTheme = theme => {
            if (theme === 'auto') {
                const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-coreui-theme', preferredTheme);
            } else {
                document.documentElement.setAttribute('data-coreui-theme', theme);
            }
        };
        
        // Set initial theme
        setTheme(getPreferredTheme());
        
        // Theme toggle listeners
        document.addEventListener('DOMContentLoaded', () => {
            const themeButtons = document.querySelectorAll('[data-coreui-theme-value]');
            
            themeButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const theme = button.getAttribute('data-coreui-theme-value');
                    setStoredTheme(theme);
                    setTheme(theme);
                    
                    // Update active state
                    themeButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                });
            });
            
            // Set initial active state
            const currentTheme = getStoredTheme() || 'auto';
            document.querySelector(`[data-coreui-theme-value="${currentTheme}"]`)?.classList.add('active');
        });
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            const storedTheme = getStoredTheme();
            if (!storedTheme || storedTheme === 'auto') {
                setTheme('auto');
            }
        });
    })();
</script>
@endpush
