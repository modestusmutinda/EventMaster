@echo off
REM ============================================================
REM  run_reminders.bat
REM  EventMaster — Daily Email Reminder Trigger
REM  Run this file via Windows Task Scheduler every morning.
REM ============================================================

REM Path to PHP executable for your XAMPP installation
SET PHP_PATH=D:\xampp\php\php.exe

REM Path to the reminder script
SET SCRIPT_PATH=d:\xampp\htdocs\EventMaster\send_reminders.php

REM Log file path (daily, e.g. reminder_log_2026-03-18.txt)
SET LOG_DIR=d:\xampp\htdocs\EventMaster\logs
IF NOT EXIST "%LOG_DIR%" MKDIR "%LOG_DIR%"
FOR /F "tokens=2 delims==" %%I IN ('wmic os get localdatetime /format:list') DO SET DT=%%I
SET LOG_FILE=%LOG_DIR%\reminder_log_%DT:~0,4%-%DT:~4,2%-%DT:~6,2%.txt

REM Run the PHP script and save output to log file
"%PHP_PATH%" "%SCRIPT_PATH%" >> "%LOG_FILE%" 2>&1

echo Done. Log written to: %LOG_FILE%
