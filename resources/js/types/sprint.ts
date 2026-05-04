export interface SprintData {
    id: number;
    name: string;
    start_date: string;
    end_date: string;
    total_hours: number;
}

export interface SprintTaskItem {
    id: number;
    task_id: number;
    code: string;
    title: string | null;
    hours: number;
    user_id: number | null;
    user_name: string | null;
    is_herdado: boolean;
    is_extra: boolean;
    type: 'herdado' | 'extra' | 'normal';
}

export interface UserTaskGroups {
    herdadas: SprintTaskItem[];
    extras: SprintTaskItem[];
    normais: SprintTaskItem[];
}

export interface UserSummary {
    id: number;
    name: string;
    capacity: number;
    used_hours: number;
    balance: number;
    status: 'ok' | 'warning' | 'overload';
    tasks: UserTaskGroups;
}

export interface SprintMetrics {
    total_hours: number;
    distributed_hours: number;
    available_hours: number;
    pending_hours: number;
    users: UserSummary[];
    backlog: SprintTaskItem[];
}

export interface UserOption {
    id: number;
    name: string;
}
