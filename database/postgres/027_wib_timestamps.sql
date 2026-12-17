-- Until this release the app's Postgres session ran in UTC while Laravel bound Asia/Jakarta
-- wall-clock timestamps without an offset, so every app-written instant is 7 hours late.
-- From now on the connection uses the app timezone (config/database.php). This shifts the
-- existing app-written values back once.
--
-- App-written values come from Laravel's 'Y-m-d H:i:s' format and so sit on a whole second;
-- values from the database's own DEFAULT NOW() carry microseconds and are already correct,
-- so only whole-second values move.
--
-- The local docker-compose migrate service re-runs every file on each start, so the shift
-- is guarded by a marker row and applies exactly once under either runner.

CREATE TABLE IF NOT EXISTS app_data_corrections (
  name TEXT PRIMARY KEY,
  applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE OR REPLACE FUNCTION pg_temp.kgj_wib(value TIMESTAMPTZ) RETURNS TIMESTAMPTZ
LANGUAGE sql STABLE AS $$
  SELECT CASE WHEN value = date_trunc('second', value) THEN value - INTERVAL '7 hours' ELSE value END
$$;

DO $$
BEGIN
  IF EXISTS (SELECT 1 FROM app_data_corrections WHERE name = '027_wib_timestamps') THEN
    RETURN;
  END IF;

  UPDATE leads SET
    created_at = pg_temp.kgj_wib(created_at),
    updated_at = pg_temp.kgj_wib(updated_at),
    archived_at = pg_temp.kgj_wib(archived_at),
    next_follow_up_at = pg_temp.kgj_wib(next_follow_up_at),
    crm_taken_over_at = pg_temp.kgj_wib(crm_taken_over_at),
    outcome_recorded_at = pg_temp.kgj_wib(outcome_recorded_at),
    source_conflict_at = pg_temp.kgj_wib(source_conflict_at);
  UPDATE lead_activity SET created_at = pg_temp.kgj_wib(created_at);
  UPDATE lead_milestones SET marked_at = pg_temp.kgj_wib(marked_at);
  UPDATE lead_collaborators SET added_at = pg_temp.kgj_wib(added_at), removed_at = pg_temp.kgj_wib(removed_at);
  UPDATE lead_source_occurrences SET created_at = pg_temp.kgj_wib(created_at);
  UPDATE lead_sync_runs SET created_at = pg_temp.kgj_wib(created_at), completed_at = pg_temp.kgj_wib(completed_at);
  UPDATE branches SET created_at = pg_temp.kgj_wib(created_at), google_sheets_synced_at = pg_temp.kgj_wib(google_sheets_synced_at);
  UPDATE branch_monthly_sheets SET
    created_at = pg_temp.kgj_wib(created_at),
    last_attempt_at = pg_temp.kgj_wib(last_attempt_at),
    last_success_at = pg_temp.kgj_wib(last_success_at);
  UPDATE branch_source_events SET created_at = pg_temp.kgj_wib(created_at);
  UPDATE cs_source_name_aliases SET created_at = pg_temp.kgj_wib(created_at);

  INSERT INTO app_data_corrections (name) VALUES ('027_wib_timestamps');
END $$;
