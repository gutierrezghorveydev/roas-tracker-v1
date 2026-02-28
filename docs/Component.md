```mermaid
graph TB
    %% Diagram: Component Architecture
    %% Title: TYPE: Component Diagram - TITLE: AdAnalytics Elite Arch
    subgraph User_Interface [Frontend - Blade Layer]
        Dashboard[Dashboard View]
        subgraph Partials [UI Modules]
            Stats[stats.blade.php]
            Table[table.blade.php]
            EmptyState[empty-state.blade.php]
        end
    end

    subgraph Logic_Layer [Application Layer]
        Request[UploadCsvRequest]
        Controller[RoasController]
        VM[RoasDashboardViewModel]
        Service[RoasProcessor Service]
    end

    subgraph Data_Layer [Infrastructure]
        DB[(MySQL Database)]
        T_Model[Transaction Model]
        PF_Model[ProcessedFile Model]
    end

    Dashboard -- Requests --> VM
    VM -- Populates --> Stats
    VM -- Populates --> Table
    VM -- Triggers --> EmptyState
    Request -- Authorizes --> Controller
    Controller -- Delegates --> Service
    Service -- Checks --> PF_Model
    Service -- Records --> T_Model
    T_Model -- Persists --> DB