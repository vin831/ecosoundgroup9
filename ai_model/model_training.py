#!/usr/bin/env python3
"""
EcoSound AI Monitor - Model Training Script

This script trains a CNN model for illegal environmental activity sound detection
using TensorFlow/Keras and Librosa for audio preprocessing.
"""

import os
import numpy as np
import librosa
import tensorflow as tf
from tensorflow.keras import layers, models
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from tensorflow.keras.utils import to_categorical
import matplotlib.pyplot as plt
import seaborn as sns
from sklearn.metrics import classification_report, confusion_matrix
import json

# Set random seeds for reproducibility
np.random.seed(42)
tf.random.set_seed(42)

# Sound classes for classification - ONLY target illegal activity sounds
SOUND_CLASSES = [
    "Chainsaw",           # Illegal logging
    "Gunshot",            # Illegal hunting
    "Explosion",          # Illegal mining
    "Heavy Machinery",    # Backhoe, bulldozer, excavator
    "Abnormal Bird Call", # Rare or danger-alert bird sounds
    "Silence"             # No sound detected
]

# Audio preprocessing parameters
SAMPLE_RATE = 22050
DURATION = 2  # seconds
N_MFCC = 13
N_MELS = 128
HOP_LENGTH = 512
N_FFT = 2048

def extract_features(file_path, duration=DURATION):
    """
    Extract MFCC and Mel-spectrogram features from audio file.
    
    Args:
        file_path (str): Path to audio file
        duration (int): Duration in seconds to process
        
    Returns:
        np.array: Combined features (MFCC + Mel-spectrogram)
    """
    try:
        # Load audio file
        audio, sample_rate = librosa.load(file_path, sr=SAMPLE_RATE, duration=duration)
        
        # Apply noise reduction
        audio = librosa.effects.remix(audio, intervals=librosa.effects.split(audio, top_db=20))
        
        # Extract MFCC features
        mfccs = librosa.feature.mfcc(y=audio, sr=sample_rate, n_mfcc=N_MFCC, 
                                   n_fft=N_FFT, hop_length=HOP_LENGTH)
        mfccs = np.mean(mfccs.T, axis=0)
        
        # Extract Mel-spectrogram features
        mel_spec = librosa.feature.melspectrogram(y=audio, sr=sample_rate, 
                                                n_mels=N_MELS, n_fft=N_FFT, hop_length=HOP_LENGTH)
        mel_spec = np.mean(mel_spec.T, axis=0)
        
        # Combine features
        features = np.concatenate([mfccs, mel_spec])
        
        return features
    except Exception as e:
        print(f"Error processing {file_path}: {e}")
        # Return zero features if error
        return np.zeros(N_MFCC + N_MELS)

def load_dataset(dataset_path):
    """
    Load audio dataset and extract features.
    
    Args:
        dataset_path (str): Path to dataset directory
        
    Returns:
        tuple: (features, labels)
    """
    features = []
    labels = []
    
    # Expected directory structure:
    # dataset_path/
    #   Chainsaw/
    #   Gunshot/
    #   Explosion/
    #   Heavy Machinery/
    #   Abnormal Bird Call/
    #   Silence/
    
    for class_name in SOUND_CLASSES:
        class_path = os.path.join(dataset_path, class_name)
        if not os.path.exists(class_path):
            print(f"Warning: Directory {class_path} does not exist")
            continue
            
        print(f"Processing {class_name} samples...")
        for filename in os.listdir(class_path):
            if filename.endswith(('.wav', '.mp3', '.flac')):
                file_path = os.path.join(class_path, filename)
                feature = extract_features(file_path)
                features.append(feature)
                labels.append(class_name)
    
    return np.array(features), np.array(labels)

def create_model(input_shape, num_classes):
    """
    Create CNN model for sound classification.
    
    Args:
        input_shape (tuple): Shape of input features
        num_classes (int): Number of output classes
        
    Returns:
        tf.keras.Model: Compiled model
    """
    model = models.Sequential([
        # Input layer
        layers.Input(shape=input_shape),
        
        # Reshape for Conv1D
        layers.Reshape((input_shape[0], 1)),
        
        # First convolutional block
        layers.Conv1D(32, 3, activation='relu'),
        layers.BatchNormalization(),
        layers.MaxPooling1D(2),
        layers.Dropout(0.25),
        
        # Second convolutional block
        layers.Conv1D(64, 3, activation='relu'),
        layers.BatchNormalization(),
        layers.MaxPooling1D(2),
        layers.Dropout(0.25),
        
        # Third convolutional block
        layers.Conv1D(128, 3, activation='relu'),
        layers.BatchNormalization(),
        layers.MaxPooling1D(2),
        layers.Dropout(0.25),
        
        # Global pooling and dense layers
        layers.GlobalAveragePooling1D(),
        layers.Dense(256, activation='relu'),
        layers.BatchNormalization(),
        layers.Dropout(0.5),
        layers.Dense(128, activation='relu'),
        layers.Dropout(0.5),
        layers.Dense(num_classes, activation='softmax')
    ])
    
    # Compile model
    model.compile(
        optimizer='adam',
        loss='categorical_crossentropy',
        metrics=['accuracy']
    )
    
    return model

def plot_training_history(history, save_path='training_history.png'):
    """
    Plot training history.
    
    Args:
        history: Training history from model.fit()
        save_path (str): Path to save plot
    """
    fig, (ax1, ax2) = plt.subplots(1, 2, figsize=(12, 4))
    
    # Plot accuracy
    ax1.plot(history.history['accuracy'], label='Training Accuracy')
    ax1.plot(history.history['val_accuracy'], label='Validation Accuracy')
    ax1.set_title('Model Accuracy')
    ax1.set_xlabel('Epoch')
    ax1.set_ylabel('Accuracy')
    ax1.legend()
    
    # Plot loss
    ax2.plot(history.history['loss'], label='Training Loss')
    ax2.plot(history.history['val_loss'], label='Validation Loss')
    ax2.set_title('Model Loss')
    ax2.set_xlabel('Epoch')
    ax2.set_ylabel('Loss')
    ax2.legend()
    
    plt.tight_layout()
    plt.savefig(save_path)
    plt.close()

def plot_confusion_matrix(y_true, y_pred, class_names, save_path='confusion_matrix.png'):
    """
    Plot confusion matrix.
    
    Args:
        y_true: True labels
        y_pred: Predicted labels
        class_names: List of class names
        save_path (str): Path to save plot
    """
    cm = confusion_matrix(y_true, y_pred)
    plt.figure(figsize=(10, 8))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', 
                xticklabels=class_names, yticklabels=class_names)
    plt.title('Confusion Matrix')
    plt.xlabel('Predicted')
    plt.ylabel('Actual')
    plt.tight_layout()
    plt.savefig(save_path)
    plt.close()

def main():
    """
    Main function to train the model.
    """
    print("EcoSound AI Monitor - Model Training")
    print("=" * 50)
    
    # Configuration
    DATASET_PATH = "dataset"  # Change this to your dataset path
    MODEL_SAVE_PATH = "ecosound_model.h5"
    HISTORY_SAVE_PATH = "training_history.json"
    
    # Check if dataset exists
    if not os.path.exists(DATASET_PATH):
        print(f"Dataset directory '{DATASET_PATH}' not found.")
        print("Please create the directory with the following structure:")
        print("dataset/")
        for class_name in SOUND_CLASSES:
            print(f"  {class_name}/")
        print("\nEach directory should contain audio files (.wav, .mp3, .flac)")
        return
    
    print("Loading dataset...")
    features, labels = load_dataset(DATASET_PATH)
    
    if len(features) == 0:
        print("No audio files found in dataset.")
        return
    
    print(f"Loaded {len(features)} samples")
    
    # Encode labels
    label_encoder = LabelEncoder()
    encoded_labels = label_encoder.fit_transform(labels)
    categorical_labels = to_categorical(encoded_labels)
    
    # Split dataset
    X_train, X_test, y_train, y_test = train_test_split(
        features, categorical_labels, test_size=0.2, random_state=42, stratify=encoded_labels
    )
    
    print(f"Training samples: {len(X_train)}")
    print(f"Testing samples: {len(X_test)}")
    
    # Create model
    print("Creating model...")
    model = create_model((X_train.shape[1],), len(SOUND_CLASSES))
    model.summary()
    
    # Train model
    print("Training model...")
    history = model.fit(
        X_train, y_train,
        epochs=50,
        batch_size=32,
        validation_data=(X_test, y_test),
        verbose=1
    )
    
    # Evaluate model
    print("Evaluating model...")
    test_loss, test_accuracy = model.evaluate(X_test, y_test, verbose=0)
    print(f"Test Accuracy: {test_accuracy:.4f}")
    
    # Make predictions for classification report
    y_pred = model.predict(X_test)
    y_pred_classes = np.argmax(y_pred, axis=1)
    y_true_classes = np.argmax(y_test, axis=1)
    
    # Print classification report
    class_names = label_encoder.classes_
    print("\nClassification Report:")
    print(classification_report(y_true_classes, y_pred_classes, target_names=class_names))
    
    # Plot results
    print("Generating plots...")
    plot_training_history(history)
    plot_confusion_matrix(y_true_classes, y_pred_classes, class_names)
    
    # Save model
    print(f"Saving model to {MODEL_SAVE_PATH}...")
    model.save(MODEL_SAVE_PATH)
    
    # Save label encoder classes
    classes_dict = {i: class_name for i, class_name in enumerate(class_names)}
    with open('classes.json', 'w') as f:
        json.dump(classes_dict, f)
    
    # Save training history
    with open(HISTORY_SAVE_PATH, 'w') as f:
        json.dump(history.history, f)
    
    print("Training completed successfully!")
    print(f"Model saved to: {MODEL_SAVE_PATH}")
    print(f"Classes saved to: classes.json")
    print(f"Training history saved to: {HISTORY_SAVE_PATH}")
    print(f"Training plot saved to: training_history.png")
    print(f"Confusion matrix saved to: confusion_matrix.png")

if __name__ == "__main__":
    main()