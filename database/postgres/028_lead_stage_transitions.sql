-- Structured stage history for the stage-movement report. Rows exist only from this release on;
-- earlier movements were recorded as free text in lead_activity and are not backfilled.
-- is_entry marks the stage a lead arrived with; from_stage/to_stage NULL means "Belum ditandai".

CREATE TABLE IF NOT EXISTS lead_stage_transitions (
  id BIGSERIAL PRIMARY KEY,
  lead_id BIGINT NOT NULL REFERENCES leads(id) ON DELETE CASCADE,
  is_entry BOOLEAN NOT NULL DEFAULT FALSE,
  from_stage VARCHAR(40),
  to_stage VARCHAR(40),
  changed_by BIGINT REFERENCES users(id) ON DELETE SET NULL,
  changed_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS lead_stage_transitions_changed_at_idx ON lead_stage_transitions (changed_at);
CREATE INDEX IF NOT EXISTS lead_stage_transitions_lead_idx ON lead_stage_transitions (lead_id);
