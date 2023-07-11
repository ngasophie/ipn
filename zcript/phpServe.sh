#!/bin/bash
cd ..
php artisan serve --port 8001 &
sleep 1
if which xdg-open > /dev/null
then
  xdg-open http://localhost:8001/api/documentation
elif which gnome-open > /dev/null
then
  gnome-open http://localhost:8001/api/documentation
fi
