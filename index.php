<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP & MySQL Development with WAMP</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            max-width: 900px; 
            margin: 40px auto; 
            padding: 20px; 
            background: #f9f9f9; 
            color: #333; 
        }
        h1, h2 { 
            color: #2c3e50; 
        }
        pre { 
            background: #eee; 
            padding: 15px; 
            border-left: 4px solid #3498db; 
            overflow-x: auto; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
        }
        th, td { 
            border: 1px solid black; 
            padding: 12px; 
            text-align: left; 
        }
        th { 
            background: #3498db; 
            color: white; 
        }
    </style>
</head>
<body>

    <h1>PHP and MySQL Local Development with WAMP</h1>
    
    <p>This is a simple demonstration website running on <strong>WAMP</strong>. It shows basic PHP functionality and explains the local server options available for PHP development.</p>
    
    <h2>Current PHP Version</h2>
    <p><?php echo "We are running PHP version: " . phpversion(); ?></p>
    
    <h2>What is WAMP?</h2>
    <p>WAMP is a local development stack specifically designed for Windows. It includes:</p>
    <ul>
        <li>Apache - the web server</li>
        <li>MySQL/MariaDB - the database</li>
        <li>PHP - the server-side scripting language</li>
    </ul>
    <p>It allows developers to test PHP applications locally before deploying them to a live servers.</p>

    <h2>WAMP vs XAMPP vs MAMP</h2>
    <table>
        <tr>
            <th>Feature</th>
            <th>WAMP</th>
            <th>XAMPP</th>
            <th>MAMP</th>
        </tr>
        <tr>
            <td>Platform</td>
            <td>Windows only</td>
            <td>Cross-platform (Windows, macOS, Linux)</td>
            <td>macOS (and Windows version available)</td>
        </tr>
        <tr>
            <td>Database</td>
            <td>MySQL or MariaDB</td>
            <td>MariaDB (previously MySQL)</td>
            <td>MySQL or MariaDB</td>
        </tr>
        <tr>
            <td>Extra Tools</td>
            <td>Minimal - Minimal, focused stack</td>
            <td>Includes Perl, FileZilla, Tomcat, etc.</td>
            <td>Basic or Pro version with extras</td>
        </tr>
        <tr>
            <td>Service Management</td>
            <td>Easy to enable/disable individual services (Apache/MySQL separately)</td>
            <td>All services bundled, can conflict with existing installations</td>
            <td>Simple start/stop, isolated ports</td>
        </tr>
        <tr>
            <td>Best For</td>
            <td>Windows users who want lightweight setup and fine control</td>
            <td>Users needing portability across OS</td>
            <td>macOS developers</td>
        </tr>
    </table>

    <h2>Why Choose WAMP?</h2>
    <p>WAMP was selected for this setup because:</p>
    <ul>
        <li>It is lightweight and specifically optimized for Windows.</li>
        <li>It allows complete control over services — for example, its built-in MySQL can be permanently disabled while using a separate standalone MySQL installation without port conflicts.</li>
        <li>Simpler and more stable when an existing MySQL instance is already present on the system.</li>
        <li>Cleaner interface and fewer unnecessary components compared to XAMPP.</li>
    </ul>

    <p>This makes WAMP the ideal choice when we need a hassle-free PHP development environment on Windows alongside a custom MySQL setup.</p>

</body>
</html>