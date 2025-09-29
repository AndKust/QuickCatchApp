# Quick Catch App

##### Quick Catch App is an application for generating tickets for events.

**How to build app:** \
In command line (for example warp), run: \
``docker compose up -d --build``

**User login:** \
For now user can login only via google: \
Endpoint: http://127.0.0.1:8000/api/auth/providers \
In response, you will receive **JWT** token which you should use for communication with API.

**Create ticket consumer:** \
In command line run: \
``php bin/console messenger:consume create_ticket`` \
or if you need to see logs: \
``php bin/console messenger:consume create_ticket -vv``



The application is still under development, if you have any question - feel free to ask :)




