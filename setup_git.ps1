# Git Setup and Commit Script
Set-Location "c:\xamppp\htdocs\Ecosound"

# Remove any existing .git directory
if (Test-Path ".git") {
    Remove-Item -Recurse -Force ".git" -ErrorAction SilentlyContinue
}

# Initialize new git repository
git init

# Configure user information
git config --global user.email "arvindelarosa@example.com"
git config --global user.name "Arvindelarosa"

# Add remote origin
git remote add origin https://github.com/Arvindelarosa/ecosoundgroup9.git

# Add all files
git add .

# Make initial commit
git commit -m "Initial commit of Ecosound system"

# Show commit log
git log --oneline

Write-Host "Git setup and initial commit completed!"