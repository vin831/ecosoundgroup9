# EcoSound AI Monitor - Architecture Diagram

## High-Level System Architecture

```mermaid
graph TB
    A[Microphone Input] --> B[Audio Capture Layer]
    B --> C[Feature Extraction<br/>Librosa MFCC/Mel-spectrogram]
    C --> D[AI Model Processing<br/>TensorFlow CNN]
    D --> E[WebSocket Streaming]
    E --> F[Web Frontend<br/>Real-time Display]
    
    G[MySQL Database] --> H[PHP Backend<br/>API Layer]
    H --> F
    D --> H
    
    subgraph AI_Components[AI Components - Python]
        C
        D
        E
    end
    
    subgraph Web_Components[Web Components - PHP/JS]
        F
        H
        G
    end
    
    style AI_Components fill:#e1f5fe
    style Web_Components fill:#f3e5f5
```

## Data Flow Process

```mermaid
graph LR
    A[Audio Input] --> B[Preprocessing<br/>Noise Reduction]
    B --> C[Feature Extraction<br/>MFCC + Mel-spectrogram]
    C --> D[Model Inference<br/>CNN Classification]
    D --> E{Confidence > 0.6?}
    E -->|Yes| F[Validate with<br/>Rolling Window]
    E -->|No| G[Classify as<br/>Silence]
    F --> H{4+ frames<br/>match?}
    H -->|Yes| I[Confirm Detection]
    H -->|No| J[Maintain Previous<br/>Classification]
    I --> K[Send to<br/>WebSocket]
    J --> K
    K --> L[Update Frontend<br/>Dashboard]
    L --> M[Log to<br/>Database]
    
    style A fill:#c8e6c9
    style B fill:#c8e6c9
    style C fill:#c8e6c9
    style D fill:#c8e6c9
    style E fill:#fff3e0
    style F fill:#c8e6c9
    style G fill:#c8e6c9
    style H fill:#fff3e0
    style I fill:#c8e6c9
    style J fill:#c8e6c9
    style K fill:#e3f2fd
    style L fill:#f3e5f5
    style M fill:#f3e5f5
```

## Component Interaction Diagram

```mermaid
sequenceDiagram
    participant User
    participant Frontend
    participant WebSocket
    participant AI_Model
    participant Database
    
    User->>Frontend: Access Dashboard
    Frontend->>WebSocket: Connect to Server
    WebSocket->>AI_Model: Initialize Detector
    User->>Frontend: Start Monitoring
    Frontend->>WebSocket: Request Audio Stream
    loop Every 1 Second
        Frontend->>WebSocket: Send Audio Chunk
        WebSocket->>AI_Model: Process Audio
        AI_Model->>AI_Model: Extract Features
        AI_Model->>AI_Model: Classify Sound
        AI_Model->>AI_Model: Apply Stabilization
        AI_Model->>WebSocket: Return Result
        WebSocket->>Frontend: Send Detection Data
        Frontend->>Frontend: Update UI Display
        Frontend->>Database: Log Event (if >0.6 conf)
    end
    User->>Frontend: Stop Monitoring
    Frontend->>WebSocket: Close Connection
```