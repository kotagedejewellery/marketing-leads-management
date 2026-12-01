CREATE TABLE IF NOT EXISTS sheet_presence_snapshots (
  branch_id BIGINT NOT NULL REFERENCES branches(id) ON DELETE CASCADE,
  spreadsheet_id VARCHAR(128) NOT NULL,
  snapshot JSONB NOT NULL,
  PRIMARY KEY (branch_id, spreadsheet_id)
);
