<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Platform pembelajaran DevOps & Sysadmin personal berbasis hands-on lab dengan AI evaluator.">
    <title>@yield('title', 'DevOps Lab') — DevOps Lab Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- highlight.js untuk syntax highlighting code blocks --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-primary: #0d1117;
            --bg-secondary: #161b22;
            --bg-card: #1c2128;
            --border: #30363d;
            --text-primary: #e6edf3;
            --text-muted: #7d8590;
            --accent: #2ea043;
            --accent-hover: #3fb950;
            --accent-glow: rgba(46, 160, 67, 0.15);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: rgba(13, 17, 23, 0.95);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 0 2rem;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
        }

        .navbar-brand .logo-icon {
            width: 28px;
            height: 28px;
            background: var(--accent);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        .navbar-host {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-family: 'JetBrains Mono', monospace;
            background: var(--bg-card);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            border: 1px solid var(--border);
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
        }

        .breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.15s;
        }

        .breadcrumb a:hover { color: var(--accent-hover); }
        .breadcrumb .sep { opacity: 0.4; }
        .breadcrumb .current { color: var(--text-primary); }

        /* Main container */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            border-color: #3d444d;
            box-shadow: 0 4px 24px rgba(0,0,0,0.3);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent-hover);
        }

        /* Badge status */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.625rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-lulus { background: rgba(46,160,67,0.15); color: #3fb950; border: 1px solid rgba(46,160,67,0.3); }
        .badge-hampir { background: rgba(210,153,34,0.15); color: #d2a520; border: 1px solid rgba(210,153,34,0.3); }
        .badge-gagal { background: rgba(248,81,73,0.15); color: #f85149; border: 1px solid rgba(248,81,73,0.3); }
        .badge-pending { background: rgba(125,133,144,0.15); color: #7d8590; border: 1px solid rgba(125,133,144,0.3); }

        /* Alert error */
        .alert-error {
            background: rgba(248,81,73,0.1);
            border: 1px solid rgba(248,81,73,0.3);
            color: #f85149;
            padding: 0.875rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
        }

        /* Prose / Markdown content */
        .prose {
            color: var(--text-primary);
            line-height: 1.75;
            font-size: 0.9375rem;
        }

        .prose h1, .prose h2, .prose h3, .prose h4 {
            color: var(--text-primary);
            font-weight: 600;
            margin: 1.5rem 0 0.75rem;
        }

        .prose h1 { font-size: 1.75rem; }
        .prose h2 { font-size: 1.375rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); }
        .prose h3 { font-size: 1.125rem; }

        .prose p { margin-bottom: 1rem; }

        .prose code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8125rem;
            background: rgba(125,133,144,0.1);
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            color: #79c0ff;
        }

        .prose pre {
            margin: 1.25rem 0;
            border-radius: 8px;
            overflow-x: auto;
            border: 1px solid var(--border);
        }

        .prose pre code {
            background: none;
            padding: 0;
            font-size: 0.8125rem;
        }

        .prose ul, .prose ol {
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .prose li { margin-bottom: 0.375rem; }

        .prose blockquote {
            border-left: 3px solid var(--accent);
            padding-left: 1rem;
            color: var(--text-muted);
            margin: 1rem 0;
        }

        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: 0.875rem;
        }

        .prose th, .prose td {
            border: 1px solid var(--border);
            padding: 0.5rem 0.75rem;
            text-align: left;
        }

        .prose th { background: var(--bg-secondary); font-weight: 600; }

        /* Textarea terminal style */
        .terminal-input {
            width: 100%;
            background: #010409;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: #7ee787;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8125rem;
            padding: 1rem;
            resize: vertical;
            min-height: 200px;
            line-height: 1.6;
            outline: none;
            transition: border-color 0.2s;
        }

        .terminal-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .terminal-input::placeholder { color: #3d4450; }
    </style>

    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('paths.index') }}" class="navbar-brand">
            <div class="logo-icon">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="white">
                    <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h13A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 12.5v-9zM1.5 3a.5.5 0 0 0-.5.5V12.5a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5V3.5a.5.5 0 0 0-.5-.5h-13zM3 5.5a.5.5 0 0 1 .854-.354l2 2a.5.5 0 0 1 0 .707l-2 2a.5.5 0 0 1-.707-.707L4.793 7.5 3.146 5.854A.5.5 0 0 1 3 5.5zM7.5 11a.5.5 0 0 1 0-1h3a.5.5 0 0 1 0 1h-3z"/>
                </svg>
            </div>
            DevOps Lab
        </a>
        <span class="navbar-host">{{ request()->getHost() }}</span>
    </nav>

    <main>
        @if(session('success'))
            <div class="container" style="padding-bottom: 0; padding-top: 1rem;">
                <x-alert type="success">{{ session('success') }}</x-alert>
            </div>
        @endif
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('pre code').forEach(el => hljs.highlightElement(el));
        });
    </script>

    @stack('scripts')
</body>
</html>
