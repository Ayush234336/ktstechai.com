@switch($name ?? 'code')
    @case('bars')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="6" y1="20" x2="6" y2="14"/><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="6"/><polyline points="4 12 10 8 14 10 20 4"/>
        </svg>
        @break
    @case('cloud')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17.5 19H9a5 5 0 1 1 .9-9.9 6 6 0 0 1 11.6 2A4 4 0 0 1 17.5 19z"/>
        </svg>
        @break
    @case('code')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="8 7 2 12 8 17"/><polyline points="16 7 22 12 16 17"/><line x1="13.5" y1="5" x2="10.5" y2="19"/>
        </svg>
        @break
    @case('shield')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><rect x="9.5" y="10" width="5" height="4.5" rx="1"/><path d="M10.5 10V8.8a1.5 1.5 0 0 1 3 0V10"/>
        </svg>
        @break
    @case('java')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 8h1.5a2.5 2.5 0 0 1 0 5H17" stroke="#0284C7" stroke-width="2"/>
            <path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8z" stroke="#0284C7" stroke-width="2" fill="#E0F2FE"/>
            <path d="M8 4c0 1.2 1.4 1.6 1.4 2.7M12 3c0 1.2 1.4 1.6 1.4 2.7" stroke="#EA580C" stroke-width="1.8"/>
            <path d="M5 21h11" stroke="#EA580C" stroke-width="2"/>
        </svg>
        @break
    @case('python')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M11.9 2C7.4 2 7.7 3.9 7.7 3.9v2h4.3v.6H6S2 6.1 2 11.7s3.4 5.4 3.4 5.4h1.9v-2.6s-.1-3.4 3.3-3.4h4.2s3.2.1 3.2-3.1V4.8S18.5 2 11.9 2zm-2.3 1.7a.85.85 0 1 1 0 1.7.85.85 0 0 1 0-1.7z" fill="#2563EB"/>
            <path d="M12.1 22c4.5 0 4.2-1.9 4.2-1.9v-2h-4.3v-.6h6s4 .4 4-5.2-3.4-5.4-3.4-5.4h-1.9v2.6s.1 3.4-3.3 3.4H9.2s-3.2-.1-3.2 3.1v3.2S5.5 22 12.1 22zm2.3-1.7a.85.85 0 1 1 0-1.7.85.85 0 0 1 0 1.7z" fill="#FACC15"/>
        </svg>
        @break
    @case('ai')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M20 9h3m-3 6h3M1 9h3m-3 6h3"/><text x="12" y="14.5" text-anchor="middle" font-size="7" font-weight="800" fill="currentColor" stroke="none">AI</text>
        </svg>
        @break
    @case('gear-check')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="8"/><path d="M9 12l2 2 4-4"/>
        </svg>
        @break
    @case('laptop-code')
    @case('laptop')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/><polyline points="9 8 7 10 9 12"/><polyline points="15 8 17 10 15 12"/>
        </svg>
        @break
    @case('cap')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/>
        </svg>
        @break
    @case('calendar')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        @break
    @case('clock')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/>
        </svg>
        @break
    @case('users')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        @break
    @case('target')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/>
        </svg>
        @break
    @case('badge')
    @case('trophy')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="9" r="6"/><path d="M9.5 14.5 8 22l4-2.2L16 22l-1.5-7.5"/>
        </svg>
        @break
    @case('api')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>
        </svg>
        @break
    @case('gear')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/>
        </svg>
        @break
    @case('rocket')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>
        </svg>
        @break
    @case('tree')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="9" y="3" width="6" height="4" rx="1"/><rect x="3" y="16" width="6" height="4" rx="1"/><rect x="15" y="16" width="6" height="4" rx="1"/><path d="M12 7v4M6 16v-5h12v5"/>
        </svg>
        @break
    @case('briefcase')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
        </svg>
        @break
    @case('database')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5"/><path d="M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3"/>
        </svg>
        @break
    @case('phone')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="11" y1="18" x2="13" y2="18"/>
        </svg>
        @break
    @case('megaphone')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
        </svg>
        @break
    @case('infinity')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18.178 8c5.096 0 5.096 8 0 8-5.095 0-7.133-8-12.739-8-4.585 0-4.585 8 0 8 5.606 0 7.644-8 12.74-8z"/>
        </svg>
        @break
    @case('building')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 21V15h6v6"/><path d="M8 7h2m4 0h2M8 11h2m4 0h2"/>
        </svg>
        @break
    @case('coins')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <ellipse cx="10" cy="6" rx="6" ry="2.5"/><path d="M4 6v4c0 1.38 2.69 2.5 6 2.5s6-1.12 6-2.5V6"/><path d="M4 10v4c0 1.38 2.69 2.5 6 2.5 1.15 0 2.23-.14 3.15-.38"/><circle cx="17" cy="16" r="4"/><path d="M17 14v4m-1.5-2h3"/>
        </svg>
        @break
    @case('chat-dots')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12a8.5 8.5 0 0 1-8.5 8.5c-1.55 0-3-.4-4.26-1.1L3 21l1.6-4.74A8.5 8.5 0 1 1 21 12z"/><circle cx="8.5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="15.5" cy="12" r="1" fill="currentColor"/>
        </svg>
        @break
    @case('checklist')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M9 12l1.8 1.8L14 10.5"/><line x1="9" y1="17" x2="15" y2="17"/>
        </svg>
        @break
    @case('excel')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="3" fill="#15803D"/>
            <path d="M13.5 7h5v10h-5" stroke="#DCFCE7" stroke-width="1.5" opacity="0.65"/>
            <path d="M7.5 8.5L12.5 15.5M12.5 8.5L7.5 15.5" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round"/>
        </svg>
        @break
    @case('powerbi')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="4" y="13" width="4" height="8" rx="1" fill="#F59E0B"/>
            <rect x="10" y="9" width="4" height="12" rx="1" fill="#FBBF24"/>
            <rect x="16" y="4" width="4" height="17" rx="1" fill="#D97706"/>
        </svg>
        @break
    @case('ml')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9.5 4a3.5 3.5 0 0 0-3.5 3.5c0 .4.07.78.2 1.14A3.5 3.5 0 0 0 4 12a3.5 3.5 0 0 0 2 3.16A3.5 3.5 0 0 0 9.5 20h1.5V4H9.5z"/><path d="M14.5 4A3.5 3.5 0 0 1 18 7.5c0 .4-.07.78-.2 1.14A3.5 3.5 0 0 1 20 12a3.5 3.5 0 0 1-2 3.16A3.5 3.5 0 0 1 14.5 20H13V4h1.5z"/>
        </svg>
        @break
    @case('api-box')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2.5"/><line x1="3" y1="8.5" x2="21" y2="8.5"/><text x="12" y="16" text-anchor="middle" font-size="6.8" font-weight="800" fill="currentColor" stroke="none">API</text>
        </svg>
        @break
    @case('hacker')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3c-3 0-5 2.4-5 5.6L5.5 14h13L17 8.6C17 5.4 15 3 12 3z"/><rect x="4" y="15" width="16" height="5.5" rx="1.5"/><circle cx="12" cy="17.8" r="0.8" fill="currentColor"/>
        </svg>
        @break
    @case('siem')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2.5"/><line x1="3" y1="8" x2="21" y2="8"/><line x1="8" y1="16" x2="8" y2="14"/><line x1="12" y1="16" x2="12" y2="11"/><line x1="16" y1="16" x2="16" y2="13"/>
        </svg>
        @break
    @case('certificate')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="15" height="13" rx="2"/><line x1="7" y1="9" x2="14" y2="9"/><line x1="7" y1="12.5" x2="11.5" y2="12.5"/><circle cx="18" cy="15" r="3"/><path d="M16.8 17.6 16 21l2-1 2 1-.8-3.4"/>
        </svg>
        @break
    @case('layers')
    @default
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
        </svg>
@endswitch
