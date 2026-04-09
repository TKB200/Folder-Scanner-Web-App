# Pen Drive Scanning Web Application

A simple web application for scanning pen drives and listing their contents.

## Features

- Lists available drives on Windows
- Allows scanning of selected drive or custom path
- Recursively scans directories
- Displays file information: name, type, size, last modified date
- Highlights potentially suspicious files (executables, scripts)

## Setup

1. Ensure XAMPP is installed and Apache is running.
2. Place this folder in `C:\xampp\htdocs\`
3. Access the application at `http://localhost/Pen%20Drive%20Scaning%20Web%20app/`

## Usage

1. Open the application in your browser.
2. Click on a drive button to scan that drive, or enter a custom path.
3. View the scan results in a table format.

## Security Note

This application runs locally and accesses the file system. Use with caution and only scan trusted drives.

## Requirements

- PHP 7+
- Windows OS (for drive detection)
- XAMPP or similar local server