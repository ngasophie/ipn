REM start cmd /k npmServe.bat
REM wait for 30 seconds before executing command2
REM timeout /t 30
start cmd /k phpServe.bat
start "" http://localhost:8001/api/documentation
