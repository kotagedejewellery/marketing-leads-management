-- CS names an admin recorded as having no active account in a branch, such as staff who left or moved.
-- The BOD dashboard shows them on their own row. Additive and idempotent; no existing row changes.
CREATE TABLE IF NOT EXISTS cs_names_without_account (
  id BIGSERIAL PRIMARY KEY,
  branch_id BIGINT NOT NULL REFERENCES branches(id) ON DELETE CASCADE,
  name VARCHAR(120) NOT NULL,
  name_key VARCHAR(120) NOT NULL,
  created_by BIGINT REFERENCES users(id) ON DELETE SET NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  UNIQUE (branch_id, name_key)
);
