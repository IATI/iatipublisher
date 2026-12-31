<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temporarily Unavailable - IATI Publisher</title>
    <style>
        :root {
            --primary: #155366;
            --secondary: #28a084;
            --text: #333333;
            --text-light: #666666;
            --background: #f5f7fa;
            --card-bg: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .maintenance-container {
            max-width: 600px;
            width: 100%;
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
        }

        .logo {
            margin-bottom: 30px;
        }

        .logo svg {
            height: 50px;
            width: auto;
            fill: var(--primary);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 24px;
            color: var(--primary);
            font-weight: 600;
        }

        .maintenance-message {
            margin-bottom: 30px;
            color: var(--text);
            font-size: 16px;
            line-height: 1.7;
            text-align: left;
        }

        .contact-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: var(--text-light);
            font-size: 14px;
        }

        .maintenance-message a {
            color: var(--primary);
            text-decoration: none;
        }

        .maintenance-message a:hover {
            text-decoration: underline;
        }

        .gear-icon {
            margin: 20px 0;
            animation: spin 10s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<div class="maintenance-container">
    <div class="logo">
        <!-- IATI-style logo placeholder -->
        <img src="/images/header-logo.svg" alt="">
    </div>

    <h1>@lang('custom_pages/maintenance_mode.services_temporarily_unavailable')</h1>

    <div class="maintenance-message">
        <p>@lang('custom_pages/maintenance_mode.unplanned_maintenance_message')</p>
        <br>
        <p>@lang('custom_pages/maintenance_mode.if_your_query_is_urgent', ['contact_link' => '<strong><a href="https://iatistandard.org/en/guidance/get-support/">' . __('custom_pages/maintenance_mode.contact_us') . '</a></strong>'])</p>
    </div>

    <div class="contact-info">
        {{-- Rendered once by `artisan down`, so this is the time the page was last generated --}}
        <p>@lang('custom_pages/maintenance_mode.last_updated', ['date' => now()->translatedFormat('j F Y, H:i T')])</p>
    </div>

</div>
</body>
</html>
