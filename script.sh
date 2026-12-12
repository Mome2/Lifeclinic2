#!/bin/bash

nohup (npm run dev; php artisan serv;) &
echo "Laravel development server and Vite asset compilation are running."