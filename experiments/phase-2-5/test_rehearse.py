"""Fictional source observations only; run python3 -m unittest discover -s experiments/phase-2-5."""
from copy import deepcopy
import unittest

from rehearse import review, summary


def observation(source="city", native_id="123", **changes):
    return dict(source=source, native_id=native_id, body="Fictional body",
                date="2027-01-12", start_time=None, title="Fictional agenda", status="scheduled",
                agenda_url="https://example.invalid/agenda",
                agenda_sha256="a" * 64) | changes


class RehearsalTest(unittest.TestCase):
    def test_same_native_id_different_source(self):
        city, county = observation(), observation("county")
        tasks = review([], [city, county], {"city": "read", "county": "read"})
        self.assertEqual(tasks, [
            ("city", "123", "verify_source", "new_observation"),
            ("county", "123", "verify_source", "new_observation"),
        ])

    def test_retry_and_reorder_do_not_generate_changes(self):
        rows = [observation(), observation("county")]
        self.assertEqual(review(rows, rows[::-1] + rows,
                                {"city": "read", "county": "read"}), [])

    def test_changed_packet_same_url(self):
        row = observation()
        self.assertEqual(review([row], [row | {"agenda_sha256": "b" * 64}], {"city": "read"}),
                         [("city", "123", "correct_record", "agenda_sha256")])

    def test_date_correction_stays_review(self):
        row = observation()
        self.assertEqual(review([row], [row | {"date": "2027-01-19"}], {"city": "read"}),
                         [("city", "123", "correct_record", "date")])

    def test_unknown_time_remains_unknown_until_observed(self):
        row = observation()
        self.assertIsNone(row["start_time"])
        self.assertEqual(review([row], [row | {"start_time": "00:00"}], {"city": "read"}),
                         [("city", "123", "correct_record", "start_time")])

    def test_missing_is_not_cancellation(self):
        row = observation()
        self.assertEqual(review([row], [], {"city": "read"}),
                         [("city", "123", "verify_source", "missing_from_listing")])
        self.assertEqual(review([row], [row | {"status": "cancelled"}], {"city": "read"}),
                         [("city", "123", "correct_record", "status")])

    def test_failed_and_unchecked_are_not_absent_meetings(self):
        tasks = review([observation(), observation("county")], [],
                       {"city": "failed", "county": "unchecked"})
        self.assertEqual(tasks, [("city", "", "verify_source", "failed"),
                                 ("county", "", "verify_source", "unchecked")])

    def test_conflicting_native_id_held(self):
        row = observation()
        self.assertEqual(review([], [row, row | {"body": "Other fictional body"}],
                                {"city": "read"}),
                         [("city", "123", "verify_source", "conflicting_native_id")])

    def test_reject_unregistered_source(self):
        with self.assertRaises(ValueError):
            review([], [observation("unknown")], {"city": "read"})

    def test_no_mutation_and_summary_stable(self):
        old, new = [observation()], [observation(agenda_sha256="b" * 64)]
        inputs = deepcopy((old, new))
        tasks = review(old, new, {"city": "read", "county": "unchecked"})
        self.assertEqual((old, new), inputs)
        self.assertEqual(summary(tasks), {"correct_record": 1, "verify_source": 1})


if __name__ == "__main__":
    unittest.main()
