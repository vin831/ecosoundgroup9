#!/usr/bin/env python3
"""
EcoSound AI Monitor - Dependency Installation Script

This script installs the required dependencies for the AI model and real-time detection system.
"""

import subprocess
import sys
import os

def install_requirements():
    """Install the required packages from requirements.txt"""
    try:
        # Get the directory of this script
        script_dir = os.path.dirname(os.path.abspath(__file__))
        requirements_file = os.path.join(script_dir, "requirements.txt")
        
        print("Installing EcoSound AI Monitor dependencies...")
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
        "numpy", "librosa", "tensorflow", "flask", "websockets"
    ]
    
    print("Checking installed packages...")
    missing_packages = []
    
    for package in required_packages:
        try:
            __import__(package)
            print(f"✅ {package} is installed")
        except ImportError:
            print(f"❌ {package} is missing")
            missing_packages.append(package)
    
    return len(missing_packages) == 0

def main():
    """Main function to install dependencies"""
    print("EcoSound AI Monitor - Dependency Installation")
    print("=" * 50)
    
    # Check current installation
    if check_installation():
        print("\n✅ All required packages are already installed!")
        return True
    
    # Install dependencies
    print("\nInstalling missing dependencies...")
    if install_requirements():
        # Verify installation
        print("\nVerifying installation...")
        if check_installation():
            print("\n🎉 All dependencies installed successfully!")
            print("\nNext steps:")
            print("1. Prepare your audio dataset in the 'dataset' directory")
            print("2. Run 'python model_training.py' to train the model")
            print("3. Run 'python start_servers.py' to start the detection system")
            return True
        else:
            print("\n❌ Installation verification failed!")
            return False
    else:
        print("\n❌ Dependency installation failed!")
        return False

if __name__ == "__main__":
    success = main()
    sys.exit(0 if success else 1)