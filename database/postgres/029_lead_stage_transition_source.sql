-- Marks where a stage move came from: 'live' (recorded when the stage changed) or
-- 'history' (rebuilt from lead_activity by leads:backfill-stage-transitions).
-- Additive and idempotent; existing rows were recorded live.
ALTER TABLE lead_stage_transitions ADD COLUMN IF NOT EXISTS source VARCHAR(20) NOT NULL DEFAULT 'live';
