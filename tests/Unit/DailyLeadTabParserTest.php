<?php

namespace Tests\Unit;

use App\Support\DailyLeadTabParser;
use RuntimeException;
use Tests\TestCase;

class DailyLeadTabParserTest extends TestCase
{
    public function test_neighbor_table_can_contain_an_extra_column_without_losing_the_primary_table(): void
    {
        $primary = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $neighbor = ['No', 'Nama/Nomor', 'Nama CS', 'Keterangan Sebelumnya', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', '', 'Definisi Leads'];
        $result = (new DailyLeadTabParser)->parseAll(['1' => [[], ['', '1 November 2026'], [...$primary, '', ...$neighbor], ['1', '081234567890', '0', 'Dilla', 'Tanya', 'Cincin', 'Halo', '10.30', 'Iklan', 'Bio', 'Warm', '', '1', 'Nama', 'Nanda', 'Tanya', 'Closing', 'Cincin', 'Halo', '', 'Teman', 'Bio', '', 'Hot']]]);
        $this->assertSame(['081234567890', 'Nama'], array_column($result['rows'], 'contact_raw'));
        $this->assertSame([], $result['errors']);
    }

    public function test_incomplete_neighbor_table_does_not_discard_primary_leads(): void
    {
        $primary = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $neighbor = ['No', 'Nama/Nomor', 'Nama CS', 'Keterangan Sebelumnya', 'Keterangan'];
        $result = (new DailyLeadTabParser)->parseAll(['1' => [[], ['', '1 November 2026'], [...$primary, '', ...$neighbor], ['1', '081234567890', '0', 'Dilla', 'Tanya', 'Cincin', 'Halo', '10.30', 'Iklan', 'Bio', 'Warm', '', '1', 'Nama', 'Nanda', 'Tanya', 'Closing']]]);
        $this->assertSame(['081234567890'], array_column($result['rows'], 'contact_raw'));
        $this->assertNotEmpty($result['errors']);
    }

    public function test_it_reads_the_first_block_label_when_other_tables_have_titles(): void
    {
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $result = (new DailyLeadTabParser)->parse('15', [
            [], ['', '27 November 2026'],
            $this->dailyRow(['Whatsapp 1', ...array_fill(0, 11, ''), 'Whatsapp 1', ...array_fill(0, 11, ''), 'FU Whatsapp']),
            $this->dailyRow($headers),
            $this->dailyRow(['1', '081234567890', '0', 'Dilla', 'Tanya', 'Cincin', 'Halo', '10.30', 'Iklan', 'Bio', 'Warm']),
        ]);

        $this->assertSame('Whatsapp 1 #1', $result['rows'][0]['source_row_no']);
    }

    public function test_daily_neighboring_tables_are_read_without_overwriting_primary_columns(): void
    {
        $primary = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $neighbor = ['No', 'Nama/Nomor', 'Nama CS', 'Keterangan Sebelumnya', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads', '', 'No', 'Nama / Nomor'];
        $headers = [...$primary, '', ...$neighbor];
        $first = ['1', '081234567890', '0', 'Dilla', 'Tanya', 'Cincin', 'Halo', '10.30', 'Iklan', 'Bio', 'Warm'];
        $second = ['2', '081234567891', '1', 'Nanda', 'Klik', 'Gelang', 'Hai', '11.30', 'Organik', 'Other', 'Cold'];
        $result = (new DailyLeadTabParser)->parse('15', [
            [], ['', '15 November 2026'], $this->dailyRow($headers),
            $this->dailyRow([...$first, '', ...array_fill(0, count($neighbor), '')]),
            $this->dailyRow($headers),
            $this->dailyRow([...$second, '', '7', '081299999999', 'Lain', 'Sebelumnya', 'Berbeda', 'Lain', 'Pesan lain', '14.00', 'Lain', 'Lain', 'Hot', '', '9', '081288888888']),
        ]);
        $this->assertSame(['081234567890', '081234567891', '081299999999'], array_column($result['rows'], 'contact_raw'));
        $this->assertSame(['Dilla', 'Nanda', 'Lain'], array_column($result['rows'], 'imported_cs_name'));
        $this->assertSame(['10.30', '11.30', '14.00'], array_column($result['rows'], 'chat_time'));
        $this->assertSame('Berbeda', $result['rows'][2]['imported_keterangan']);
        $this->assertSame('Sebelumnya', $result['rows'][2]['imported_previous_keterangan']);
        $this->assertNull($result['rows'][2]['respond_time']);
        $this->assertStringContainsString('(kolom ', $result['rows'][2]['source_row_no']);
    }

    public function test_it_reads_repeated_daily_blocks_without_colliding_their_row_numbers(): void
    {
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];
        $parser = new DailyLeadTabParser;

        $result = $parser->parse('17', [
            [],
            ['', '17 November 2026'],
            $this->dailyRow(['Whatsapp 1']),
            $this->dailyRow($headers),
            $this->dailyRow(['1', '+62 851-0000-0001 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm']),
            $this->dailyRow(['Whatsapp 2']),
            $this->dailyRow($headers),
            $this->dailyRow(['1', '+62 851-0000-0002 Dita', '0', 'Sisil', 'Klik saja', '', 'Halo Dita', '10.48', 'Iklan', 'Bio', 'Cold']),
        ]);

        $this->assertSame(['Whatsapp 1 #1', 'Whatsapp 2 #1'], array_column($result['rows'], 'source_row_no'));
        $this->assertSame('Halo Rini', $result['rows'][0]['greeting']);
        $this->assertSame(1, $result['missing_source_fields']);
    }

    public function test_it_rejects_a_daily_block_without_all_source_headers(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('belum lengkap');

        (new DailyLeadTabParser)->parse('17', [
            [],
            ['', '17 November 2026'],
            $this->dailyRow(['Whatsapp 1']),
            $this->dailyRow(['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads']),
        ]);
    }

    public function test_it_reads_a_daily_table_after_it_is_shifted_and_its_headers_are_formatted_differently(): void
    {
        $parser = new DailyLeadTabParser;

        $result = $parser->parse('1', [
            [],
            ['', '1 November 2026'],
            $this->rowAt(4, ['Whatsapp 1']),
            $this->rowAt(4, ['No.', 'Nama / Nomor', "Respond\nTime", 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting*', 'Waktu Chat', "Keterangan\u{00a0}Sumber", 'Keterangan Campaign', 'Definisi Leads']),
            $this->rowAt(4, ['1', '+62 851-0000-0001 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm']),
        ]);

        $this->assertSame('Whatsapp 1 #1', $result['rows'][0]['source_row_no']);
        $this->assertSame('+62 851-0000-0001 Rini', $result['rows'][0]['contact_raw']);
        $this->assertSame('Halo Rini', $result['rows'][0]['greeting']);
    }

    public function test_it_keeps_valid_daily_tabs_when_another_tab_has_an_invalid_header(): void
    {
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];

        $result = (new DailyLeadTabParser)->parseAll([
            '1' => [
                [],
                ['', '1 November 2026'],
                $this->dailyRow($headers),
                $this->dailyRow(['1', '+62 851-0000-0001 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm']),
            ],
            '2' => [
                [],
                ['', '2 November 2026'],
                $this->dailyRow(['No', 'Nama/Nomor', 'Respond Time']),
            ],
        ]);

        $this->assertCount(1, $result['rows']);
        $this->assertSame('1', $result['rows'][0]['source_tab']);
        $this->assertSame(['Tab 2: Header lead utama pada tab 2, baris 3 belum lengkap: Nama CS, Keterangan, Kebutuhan, Greeting, Waktu Chat, Keterangan Sumber, Keterangan Campaign, Definisi Leads.'], $result['errors']);
    }

    public function test_it_ignores_an_empty_future_daily_tab(): void
    {
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];

        $result = (new DailyLeadTabParser)->parseAll([
            '1' => [
                [],
                ['', '1 November 2026'],
                $this->dailyRow($headers),
                $this->dailyRow(['1', '+62 851-0000-0001 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm']),
            ],
            '31' => [[], [], []],
        ]);

        $this->assertCount(1, $result['rows']);
        $this->assertSame([], $result['errors']);
    }

    public function test_it_ignores_a_partial_repeated_header_after_a_complete_header(): void
    {
        $headers = ['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', 'Greeting', 'Waktu Chat', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads'];

        $result = (new DailyLeadTabParser)->parse('1', [
            [],
            ['', '1 November 2026'],
            $this->dailyRow($headers),
            $this->dailyRow(['1', '+62 851-0000-0001 Rini', '0', 'Sisil', 'Tanya-Tanya', 'Cincin nikah', 'Halo Rini', '10.46', 'Organik', 'Other', 'Warm']),
            $this->dailyRow(['No', 'Nama/Nomor', 'Respond Time', 'Nama CS', 'Keterangan', 'Kebutuhan', '', '', 'Keterangan Sumber', 'Keterangan Campaign', 'Definisi Leads']),
            $this->dailyRow(['2', '+62 851-0000-0002 Dita', '0', 'Sisil', 'Klik saja', '', 'Halo Dita', '10.48', 'Iklan', 'Bio', 'Cold']),
        ]);

        $this->assertSame(['1 November 2026 #1', '1 November 2026 #2'], array_column($result['rows'], 'source_row_no'));
    }

    /** @param list<string> $values
     *  @return list<string> */
    private function dailyRow(array $values): array
    {
        return [...array_fill(0, 15, ''), ...$values];
    }

    /** @param list<string> $values
     *  @return list<string> */
    private function rowAt(int $column, array $values): array
    {
        return [...array_fill(0, $column, ''), ...$values];
    }
}
