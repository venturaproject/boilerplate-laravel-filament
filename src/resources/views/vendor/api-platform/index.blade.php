<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>API Docs</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/api-platform/swagger-ui/swagger-ui.css') }}" />
    <script src="{{ asset('vendor/api-platform/swagger-ui/swagger-ui-bundle.js') }}"></script>
    <script src="{{ asset('vendor/api-platform/swagger-ui/swagger-ui-standalone-preset.js') }}"></script>
  </head>
  <body>
    <div id="swagger-ui"></div>
    <script>
      const ui = SwaggerUIBundle({
        url: "{{ url('/docs.json') }}",
        dom_id: '#swagger-ui',
        presets: [
          SwaggerUIBundle.presets.apis,
          SwaggerUIStandalonePreset
        ],
        layout: "BaseLayout",
        validatorUrl: null,
        docExpansion: "none",
        operationsSorter: "alpha",
        requestInterceptor: (request) => {
          const token = localStorage.getItem('jwt_token');
          if (token) {
            request.headers['Authorization'] = 'Bearer ' + token;
          }
          return request;
        }
      });

      window.ui = ui;
    </script>

    <script>
      // Prompt to set JWT manually
      const token = prompt("Introduce tu JWT para autenticar las peticiones:");
      if (token) {
        localStorage.setItem("jwt_token", token);
        alert("Token guardado. Recarga la página para que se aplique.");
      }
    </script>
  </body>
</html>
