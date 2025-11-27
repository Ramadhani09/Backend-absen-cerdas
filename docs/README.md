# Smart Attendance System - API Documentation

This directory contains the complete API documentation for the Smart Attendance System backend.

## Table of Contents

1. [API Documentation](api_documentation.md) - Complete API specification including:
   - Authentication endpoints
   - Student endpoints
   - Teacher/Admin endpoints
   - Data models and relationships
   - Error handling
   - Setup and installation guide

## Overview

The Smart Attendance System is a Laravel-based backend that provides RESTful API endpoints for a smart attendance application with face recognition capabilities. The system supports:

- Student authentication using NIS and password
- Teacher/Admin authentication using email and password
- Attendance processing with face recognition
- Class and student management
- Attendance reporting

## Key Features

- **Role-based Access Control**: Separate endpoints for students, teachers, and admins
- **Face Recognition Integration**: Ready for face recognition library integration
- **Comprehensive Attendance Tracking**: Detailed attendance records with timestamps
- **Data Relationships**: Proper Eloquent relationships between all models
- **Standardized Responses**: Consistent JSON response format across all endpoints
- **Error Handling**: Detailed error responses with appropriate HTTP status codes

## Getting Started

See the [Setup and Installation Guide](api_documentation.md#setup-and-installation-guide) in the API documentation for detailed instructions on setting up and running the application.

## API Endpoints

Refer to the [API Documentation](api_documentation.md) for detailed information about all available endpoints, request/response formats, and authentication requirements.