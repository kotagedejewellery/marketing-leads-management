CREATE TABLE IF NOT EXISTS lead_sheet_origins (
  lead_id BIGINT PRIMARY KEY REFERENCES leads(id) ON DELETE CASCADE,
  spreadsheet_id VARCHAR(128) NOT NULL,
  source_branch_id BIGINT REFERENCES branches(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS lead_activity_automatic_archive_recent_idx
  ON lead_activity (created_at, lead_id)
  WHERE action IN ('Lead diarsipkan otomatis', 'Lead dipulihkan otomatis');
