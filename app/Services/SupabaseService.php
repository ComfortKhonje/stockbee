<?php

namespace App\Services;

class SupabaseService
{
    protected $supabaseUrl;
    protected $supabaseKey;

    public function __construct()
    {
        $this->supabaseUrl = config('services.supabase.url');
        $this->supabaseKey = config('services.supabase.anon_key');
    }

    /**
     * Get Supabase configuration for frontend.
     */
    public function getConfig()
    {
        return [
            'url' => $this->supabaseUrl,
            'anon_key' => $this->supabaseKey,
        ];
    }

    /**
     * Get realtime configuration.
     */
    public function getRealtimeConfig()
    {
        return [
            'url' => $this->supabaseUrl,
            'key' => $this->supabaseKey,
            'realtime_url' => str_replace('https://', 'wss://', $this->supabaseUrl) . '/realtime/v1',
        ];
    }

    /**
     * Generate realtime channel name for a table.
     */
    public function getTableChannel(string $table): string
    {
        return "public:{$table}";
    }

    /**
     * Generate realtime channel name for a specific record.
     */
    public function getRecordChannel(string $table, int $id): string
    {
        return "public:{$table}:{$id}";
    }

    /**
     * Get table realtime configuration.
     */
    public function getTableRealtimeConfig(string $table, string $event = '*')
    {
        return [
            'event' => $event,
            'schema' => 'public',
            'table' => $table,
        ];
    }

    /**
     * Get record realtime configuration.
     */
    public function getRecordRealtimeConfig(string $table, int $id, string $event = '*')
    {
        return [
            'event' => $event,
            'schema' => 'public',
            'table' => $table,
            'filter' => "id=eq.{$id}",
        ];
    }
}
