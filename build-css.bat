@echo off
echo Building Tailwind CSS...
npx tailwindcss -i ./assets/css/input.css -o ./assets/css/style.css --minify
echo Build complete!