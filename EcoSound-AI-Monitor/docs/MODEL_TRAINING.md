# AI Model Training Guide

## 🧠 Model Architecture

The EcoSound AI Monitor uses a 1D Convolutional Neural Network (CNN) for sound classification. This architecture is specifically designed for audio classification tasks and provides excellent performance with relatively low computational requirements.

### Network Structure

```
Input (Audio Waveform) 
  ↓
Preprocessing (Mel Spectrogram)
  ↓
Conv1D Layer 1 (32 filters, kernel size 3, ReLU activation)
  ↓
MaxPooling1D Layer 1 (pool size 2)
  ↓
Conv1D Layer 2 (64 filters, kernel size 3, ReLU activation)
  ↓
MaxPooling1D Layer 2 (pool size 2)
  ↓
Conv1D Layer 3 (128 filters, kernel size 3, ReLU activation)
  ↓
GlobalMaxPooling1D
  ↓
Dense Layer 1 (128 neurons, ReLU activation)
  ↓
Dropout Layer (0.5 dropout rate)
  ↓
Dense Layer 2 (64 neurons, ReLU activation)
  ↓
Output Layer (11 neurons, Softmax activation)
```

### Target Classes

The model is trained to recognize 11 sound classes:

1. **Chainsaw** - Illegal logging activity
2. **Logging Truck** - Heavy vehicle associated with logging
3. **Tree Falling** - Impact sounds of falling trees
4. **Excavator** - Heavy machinery sounds
5. **Wood Chopping** - Axe/chainsaw-like sounds
6. **Silence** - No significant sound
7. **Ambient Noise** - Background environmental sounds
8. **People Talking** - Human speech
9. **Birds** - Bird calls and songs
10. **Insects** - Insect buzzing and chirping
11. **Wind** - Wind noise

Only the first 5 classes are considered threats and will trigger alerts.

## 📊 Dataset Preparation

### Data Sources

The training dataset should include:

1. **Positive Samples** (Illegal Logging Sounds)
   - Chainsaw recordings from various manufacturers
   - Logging truck engine and movement sounds
   - Tree falling and impact sounds
   - Excavator/bulldozer operational sounds
   - Wood chopping/axe sounds

2. **Negative Samples** (False Positives)
   - Silence recordings
   - Ambient forest/environmental sounds
   - People talking in forest environments
   - Bird calls (especially those that might be mistaken)
   - Insect sounds common in forest environments
   - Wind sounds at various intensities

### Data Collection Guidelines

#### Recording Quality
- Sample rate: 44.1 kHz (CD quality) or higher
- Bit depth: 16-bit or higher
- Mono channel preferred
- Minimum 5 seconds per sample
- Maximum 30 seconds per sample

#### Environmental Conditions
- Record in various forest environments
- Capture sounds at different distances
- Include recordings with varying background noise levels
- Record during different times of day
- Capture seasonal variations

#### Annotation Requirements
- Each audio file must be labeled with its class
- Timestamp annotations for events within longer recordings
- Confidence scores for ambiguous samples
- Metadata including location, date, and recording equipment

### Data Augmentation

To improve model robustness, apply the following augmentations:

1. **Time Stretching** (0.8x to 1.2x)
2. **Pitch Shifting** (±2 semitones)
3. **Dynamic Range Compression**
4. **Background Noise Addition**
5. **Reverberation Simulation**
6. **Volume Normalization**

## 🔧 Preprocessing Pipeline

### Step 1: Audio Loading
Load audio files and convert to mono if necessary.

### Step 2: Resampling
Resample all audio to a consistent sample rate (44.1 kHz recommended).

### Step 3: Normalization
Normalize audio amplitude to [-1, 1] range.

### Step 4: Segmentation
Split longer recordings into 5-second segments with 1-second overlap.

### Step 5: Mel Spectrogram Generation
Convert audio segments to Mel spectrograms with the following parameters:
- FFT window size: 2048 samples
- Hop length: 512 samples
- Mel bands: 128
- Frequency range: 20 Hz to 11025 Hz

### Step 6: Feature Scaling
Normalize Mel spectrograms to zero mean and unit variance.

## 🏋️ Training Process

### Environment Setup

1. Install required dependencies:
```bash
pip install tensorflow librosa numpy pandas scikit-learn matplotlib
```

2. Prepare dataset directory structure:
```
dataset/
├── chainsaw/
├── logging_truck/
├── tree_falling/
├── excavator/
├── wood_chopping/
├── silence/
├── ambient_noise/
├── people_talking/
├── birds/
├── insects/
└── wind/
```

### Training Script

```python
import tensorflow as tf
from tensorflow.keras import layers, models
import numpy as np
import librosa
import os

# Model definition
def create_model(input_shape, num_classes):
    model = models.Sequential([
        layers.Input(shape=input_shape),
        layers.Conv1D(32, 3, activation='relu'),
        layers.MaxPooling1D(2),
        layers.Conv1D(64, 3, activation='relu'),
        layers.MaxPooling1D(2),
        layers.Conv1D(128, 3, activation='relu'),
        layers.GlobalMaxPooling1D(),
        layers.Dense(128, activation='relu'),
        layers.Dropout(0.5),
        layers.Dense(64, activation='relu'),
        layers.Dense(num_classes, activation='softmax')
    ])
    return model

# Load and preprocess data
def load_data(data_dir):
    # Implementation depends on your data format
    # This is a placeholder
    pass

# Training configuration
BATCH_SIZE = 32
EPOCHS = 50
LEARNING_RATE = 0.001

# Load data
X_train, y_train, X_val, y_val = load_data('dataset/')

# Create model
model = create_model((128, 128), 11)  # Adjust input shape as needed

# Compile model
model.compile(
    optimizer=tf.keras.optimizers.Adam(learning_rate=LEARNING_RATE),
    loss='categorical_crossentropy',
    metrics=['accuracy']
)

# Train model
history = model.fit(
    X_train, y_train,
    batch_size=BATCH_SIZE,
    epochs=EPOCHS,
    validation_data=(X_val, y_val),
    callbacks=[
        tf.keras.callbacks.EarlyStopping(patience=5),
        tf.keras.callbacks.ModelCheckpoint('best_model.h5', save_best_only=True)
    ]
)

# Save final model
model.save('ecosound_model.h5')
```

### Training Parameters

| Parameter | Value | Description |
|-----------|-------|-------------|
| Batch Size | 32 | Number of samples per gradient update |
| Epochs | 50 | Maximum number of training iterations |
| Learning Rate | 0.001 | Initial learning rate for Adam optimizer |
| Dropout Rate | 0.5 | Fraction of input units to drop |
| Early Stopping | Patience=5 | Stop training when validation loss stops improving |

## 📈 Evaluation Metrics

### Primary Metrics

1. **Accuracy**: Overall correctness of predictions
2. **Precision**: Proportion of positive identifications that were correct
3. **Recall**: Proportion of actual positives that were identified correctly
4. **F1-Score**: Harmonic mean of precision and recall

### Class-Specific Metrics

Focus particularly on the 5 threat classes:
- Chainsaw
- Logging Truck
- Tree Falling
- Excavator
- Wood Chopping

### Threshold Optimization

Determine optimal confidence thresholds for each class:
- Target: ≥95% confidence for threat detection
- Minimize false positives for non-threat classes

## 🚀 Model Conversion for TensorFlow.js

After training, convert the model for browser use:

```bash
# Install TensorFlow.js converter
pip install tensorflowjs

# Convert model
tensorflowjs_converter \
  --input_format=keras \
  ecosound_model.h5 \
  tfjs_model/
```

This creates a directory with:
- `model.json`: Model architecture
- `group1-shard1of1.bin`: Model weights

## 🧪 Model Validation

### Testing Protocol

1. **Holdout Test Set**: 20% of data reserved for final evaluation
2. **Cross-Validation**: 5-fold cross-validation during training
3. **Real-World Testing**: Field testing in actual forest environments

### Performance Benchmarks

| Metric | Target | Actual |
|--------|--------|--------|
| Overall Accuracy | ≥90% | TBD |
| Threat Detection Precision | ≥95% | TBD |
| Threat Detection Recall | ≥90% | TBD |
| False Positive Rate | ≤5% | TBD |
| Inference Time | ≤100ms | TBD |

### Edge Case Testing

Validate performance with:
- Low-quality recordings
- High background noise
- Overlapping sounds
- Different microphone types
- Various environmental conditions

## 🛠️ Model Optimization

### Quantization

Reduce model size and improve inference speed:

```python
# Post-training quantization
converter = tf.lite.TFLiteConverter.from_keras_model(model)
converter.optimizations = [tf.lite.Optimize.DEFAULT]
tflite_model = converter.convert()
```

### Pruning

Remove unnecessary weights:

```python
# Magnitude-based pruning
prune_low_magnitude = tfmot.sparsity.keras.prune_low_magnitude

# Compute a cumulative distribution function (CDF) based on the weights
pruning_params = {
    'pruning_schedule': tfmot.sparsity.keras.PolynomialDecay(
        initial_sparsity=0.50,
        final_sparsity=0.80,
        begin_step=0,
        end_step=1000
    )
}
```

## 📦 Model Deployment

### Browser Integration

Load the model in the browser:

```javascript
import * as tf from '@tensorflow/tfjs';

async function loadModel() {
  const model = await tf.loadLayersModel('path/to/model.json');
  return model;
}

async function predict(audioData) {
  const model = await loadModel();
  const prediction = model.predict(tf.tensor(audioData));
  return prediction.dataSync();
}
```

### Performance Considerations

1. **Model Size**: Keep under 10MB for web deployment
2. **Inference Time**: Optimize for <100ms per prediction
3. **Memory Usage**: Monitor browser memory consumption
4. **Caching**: Cache model in browser storage

## 🔄 Continuous Improvement

### Feedback Loop

1. Collect misclassified samples from production
2. Annotate and add to training dataset
3. Retrain model with expanded dataset
4. Validate improvements
5. Deploy updated model

### A/B Testing

Compare model versions:
- Split traffic between models
- Measure performance differences
- Gradually shift to better-performing model

## 📚 Resources

### Recommended Papers
1. "CNN Architectures for Large-Scale Audio Classification" - Google Research
2. "Environmental Sound Classification with Convolutional Neural Networks" - IEEE
3. "Transfer Learning for Audio Classification" - Stanford University

### Datasets
1. ESC-50: Environmental Sound Classification dataset
2. UrbanSound8K: Urban sound classification dataset
3. FreeSound: Community-driven audio samples

### Tools
1. Librosa: Python library for audio analysis
2. Audacity: Open-source audio editor
3. TensorBoard: Visualization toolkit for TensorFlow

This guide provides a comprehensive framework for training the EcoSound AI model. Adapt the specifics based on your data availability and computational resources.