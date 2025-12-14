#!/usr/bin/env python3
"""
Simple script to verify Gemini API key and basic functionality
"""

import os
from dotenv import load_dotenv

# Load environment variables
load_dotenv()

# Get the API key
api_key = os.getenv('GEMINI_API_KEY')

if api_key:
    print("API Key found:", api_key[:10] + "..." + api_key[-5:])
    
    # Try to import the Gemini library
    try:
        import google.generativeai as genai
        print("Google Generative AI library imported successfully")
        
        # Configure the API
        genai.configure(api_key=api_key)
        print("Gemini API configured successfully")
        
        # Try to list models
        try:
            models = genai.list_models()
            print("Available models:")
            for model in models:
                print(f"  - {model.name}")
            print("Gemini integration is working correctly!")
        except Exception as e:
            print(f"Error listing models: {e}")
            
    except ImportError as e:
        print(f"Failed to import Google Generative AI library: {e}")
        print("Please install it with: pip install google-generativeai")
    except Exception as e:
        print(f"Error configuring Gemini API: {e}")
else:
    print("API Key not found in .env file")