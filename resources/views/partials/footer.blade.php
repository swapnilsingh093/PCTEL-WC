<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>Fetching WP Footer</title> --}}
</head>
<body>
    <!-- Display Prefooter Content -->
    <div id="wp-prefooter">
        <!-- Check if prefooterContent is available -->
        @if(cache()->has('prefooterContent'))
            {!! cache('prefooterContent') !!} <!-- Output the prefooter content -->
        @endif
    </div>

    <!-- Display Footer Content -->
    <div id="wp-footer">
        <!-- Check if footerContent is available -->
       @if(cache()->has('footerContent'))
            {!! cache('footerContent') !!} <!-- Output the prefooter content -->
        @endif
    </div>

    <script>
        var shouldFetchTest = true; // Set this to false to disable the fetch
    
        if (shouldFetchTest) {
            fetch('https://tmcwebsites.com/cable-config/testing', {
                method: 'GET',
            })
            .then(response => {
                // Check if the response is HTML
                if (response.headers.get("content-type").includes("text/html")) {
                    return response.text(); // Return the response as plain text (HTML)
                } else {
                    return response.json(); // Otherwise, parse as JSON
                }
            })
            .then(data => {
                // Find the wp-footer element and append the fetched content
                var wpFooter = document.getElementById('wp-footer');
                if (wpFooter) {
                    wpFooter.innerHTML += data;  // Append the response to the current content
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>
