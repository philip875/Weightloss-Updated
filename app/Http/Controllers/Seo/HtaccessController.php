<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class HtaccessController extends Controller
{
    public function index()
    {
        $htaccessPath = public_path('.htaccess');
        $content = '';

        if (File::exists($htaccessPath)) {
            $content = File::get($htaccessPath);
        } else {
            // Default .htaccess content for Laravel
            $content = $this->getDefaultHtaccessContent();
        }

        return view('seo.htaccess.index', compact('content'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'content' => 'required|string'
        ]);

        try {
            $htaccessPath = public_path('.htaccess');

            // Create backup before updating
            if (File::exists($htaccessPath)) {
                $backupPath = public_path('.htaccess.backup.' . date('Y-m-d-H-i-s'));
                File::copy($htaccessPath, $backupPath);
            }

            // Write new content
            File::put($htaccessPath, $request->content);

            // Validate the .htaccess file
            $validationErrors = $this->validateHtaccess($request->content);

            if (!empty($validationErrors)) {
                return redirect()->back()->with('warning', 'File updated but has validation warnings')->withInput();
            }

            return redirect()->route('seo.htaccess.index')->with('success', '.htaccess file updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating .htaccess file: ' . $e->getMessage())->withInput();
        }
    }

    public function validate(Request $request)
    {
        $request->validate([
            'content' => 'required|string'
        ]);

        $errors = $this->validateHtaccess($request->content);

        return response()->json([
            'valid' => empty($errors),
            'errors' => $errors
        ]);
    }

    public function backup()
    {
        try {
            $htaccessPath = public_path('.htaccess');

            if (!File::exists($htaccessPath)) {
                return redirect()->back()->with('error', '.htaccess file not found!');
            }

            $backupPath = public_path('.htaccess.backup.' . date('Y-m-d-H-i-s'));
            File::copy($htaccessPath, $backupPath);

            return redirect()->back()->with('success', 'Backup created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating backup: ' . $e->getMessage());
        }
    }

    public function restore()
    {
        try {
            $htaccessPath = public_path('.htaccess');
            $defaultContent = $this->getDefaultHtaccessContent();

            File::put($htaccessPath, $defaultContent);

            return redirect()->route('seo.htaccess.index')->with('success', '.htaccess file restored to default!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error restoring .htaccess file: ' . $e->getMessage());
        }
    }

    private function validateHtaccess($content)
    {
        $errors = [];
        $lines = explode("\n", $content);

        foreach ($lines as $lineNumber => $line) {
            $line = trim($line);

            // Skip empty lines and comments
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }

            // Check for common issues
            if (preg_match('/RewriteEngine\s+/i', $line)) {
                if (!preg_match('/RewriteEngine\s+(On|Off)/i', $line)) {
                    $errors[] = "Line " . ($lineNumber + 1) . ": Invalid RewriteEngine directive";
                }
            }

            // Check for valid directive format
            if (preg_match('/^[A-Za-z]+/', $line) && !preg_match('/^[A-Za-z]+\s+/', $line)) {
                $errors[] = "Line " . ($lineNumber + 1) . ": Directive missing arguments";
            }

            // Check for unmatched brackets
            if (preg_match('/^<[^>]*$/', $line) || preg_match('/^[^<]*>$/', $line)) {
                $errors[] = "Line " . ($lineNumber + 1) . ": Unmatched brackets";
            }
        }

        return $errors;
    }

    private function getDefaultHtaccessContent()
    {
        return '<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>';
    }
}
