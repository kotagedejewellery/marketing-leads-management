-- Adds the read-only BOD role and its branch scope. Additive and idempotent; no existing row changes.
-- The original role checks have generated names on some databases, so they are found by definition.
DO $$
DECLARE
  existing RECORD;
BEGIN
  FOR existing IN
    SELECT conname FROM pg_constraint
    WHERE conrelid = 'public.users'::regclass
      AND contype = 'c'
      AND pg_get_constraintdef(oid) LIKE '%role%'
  LOOP
    EXECUTE format('ALTER TABLE users DROP CONSTRAINT %I', existing.conname);
  END LOOP;
END $$;

ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('admin', 'cs', 'bod'));
ALTER TABLE users ADD CONSTRAINT users_role_branch_check
  CHECK ((role IN ('admin', 'bod') AND branch_id IS NULL) OR (role = 'cs' AND branch_id IS NOT NULL));

-- TRUE: every branch. FALSE: only the branches listed in bod_branch_access, so an empty list shows nothing.
ALTER TABLE users ADD COLUMN IF NOT EXISTS bod_all_branches BOOLEAN NOT NULL DEFAULT FALSE;

CREATE TABLE IF NOT EXISTS bod_branch_access (
  user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  branch_id BIGINT NOT NULL REFERENCES branches(id) ON DELETE CASCADE,
  PRIMARY KEY (user_id, branch_id)
);
