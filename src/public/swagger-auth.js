window.onload = function () {
    const ui = window.ui;
  
    if (ui) {
      ui.initOAuth({
        clientId: "dummy-client-id",
        clientSecret: "dummy-client-secret",
        realm: "dummy-realm",
        appName: "Dummy App",
        scopeSeparator: " ",
        scopes: [],
        additionalQueryStringParams: {}
      });
  
      // 👇 Aquí forzamos que todas las peticiones incluyan el token
      ui.getSystem().authActions.authorize({
        api: {
          name: "Authorization",
          schema: {
            type: "apiKey",
            in: "header",
            name: "Authorization",
          },
          value: "Bearer TU_TOKEN_JWT_AQUI"
        }
      });
    }
  };
  