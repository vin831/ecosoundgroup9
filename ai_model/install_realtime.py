#!/usr/bin/env python3
"""
EcoSound AI Monitor - Real-Time Processing Installation Script

This script installs the required dependencies for real-time illegal activity 
sound detection.
"""

import subprocess
import sys
import os

def install_requirements():
    """Install the required packages from requirements.txt"""
    try:
        # Get the directory of this script
        script_dir = os.path.dirname(os.path.abspath(__file__))
        requirements_file = os.path.join(script_dir, "realtime_requirements.txt")
        
        print("Installing real-time processing dependencies...")
        print(f"Using requirements file: {requirements_file}")
        
        # Install packages using pip
        result = subprocess.run([
            sys.executable, "-m", "pip", "install", "-r", requirements_file
        ], capture_output=True, text=True)
        
        if result.returncode == 0:
            print("✅ Dependencies installed successfully!")
            return True
        else:
            print("❌ Failed to install dependencies:")
            print(result.stderr)
            return False
            
    except Exception as e:
        print(f"❌ Error during installation: {e}")
        return False

def check_installation():
    """Check if required packages are installed"""
    required_packages = [
        "websockets",
        "numpy", 
        "librosa",
        "sounddevice",
        "scipy",
        "matplotlib"
    ]
    
    print("\nChecking installed packages...")
    missing_packages = []
    
    for package in required_packages:
        try:
            __import__(package)
            print(f"✅ {package}: Installed")
        except ImportError:
            print(f"❌ {package}: Missing")
            missing_packages.append(package)
    
    if missing_packages:
        print(f"\nMissing packages: {', '.join(missing_packages)}")
        return False
    else:
        print("\n✅ All required packages are installed!")
        return True

def main():
    """Main installation function"""
    print("EcoSound AI Monitor - Real-Time Processing Setup")
    print("=" * 50)
    
    # Install requirements
    if install_requirements():
        # Verify installation
        if check_installation():
            print("\n🎉 Real-time processing environment is ready!")
            print("\nTo start the real-time detection system:")
            print("1. Run the WebSocket server: python websocket_server.py")
            print("2. Run the demo client: python demo_realtime.py")
            print("\nFor continuous monitoring, you can also:")
            print("- Use the web interface at http://localhost/dashboard.php")
            print("- Check the enhanced monitoring page for real-time visualization")
        else:
            print("\n⚠️  Some packages may not have installed correctly.")
            print("Please check the error messages above.")
    else:
        print("\n❌ Installation failed.")
        print("Please check the error messages and try again.")

if __name__ == "__main__":
    main()