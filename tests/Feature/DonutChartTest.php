<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\View\ViewException;
use Tests\TestCase;

class DonutChartTest extends TestCase
{
    public function test_chart_renders_each_percentage_as_a_segment_and_in_the_legend(): void
    {
        $items = [
            ['label' => 'First', 'value' => 25, 'color' => '#FF751F'],
            ['label' => 'Second', 'value' => 35.5, 'color' => '#FAD68F'],
            ['label' => 'Third', 'value' => 39.5, 'color' => '#2E2C93'],
        ];

        $view = $this->blade('<x-donut-chart center-label="Breakdown" :items="$items" />', ['items' => $items]);

        $view->assertSee('Breakdown: First: 25%, Second: 35.5%, Third: 39.5%')
            ->assertSeeInOrder(['First', '25%', 'Second', '35.5%', 'Third', '39.5%']);

        $document = new DOMDocument;
        $this->assertTrue($document->loadXML((string) $view));
        $segments = (new DOMXPath($document))->query('//svg/circle[@pathLength]');

        $this->assertCount(3, $segments);
        $this->assertSame('#FF751F', $segments->item(0)->getAttribute('stroke'));
        $this->assertSame('25 75', $segments->item(0)->getAttribute('stroke-dasharray'));
        $this->assertSame('0', $segments->item(0)->getAttribute('stroke-dashoffset'));
        $this->assertSame('#FAD68F', $segments->item(1)->getAttribute('stroke'));
        $this->assertSame('35.5 64.5', $segments->item(1)->getAttribute('stroke-dasharray'));
        $this->assertSame('-25', $segments->item(1)->getAttribute('stroke-dashoffset'));
        $this->assertSame('#2E2C93', $segments->item(2)->getAttribute('stroke'));
        $this->assertSame('39.5 60.5', $segments->item(2)->getAttribute('stroke-dasharray'));
        $this->assertSame('-60.5', $segments->item(2)->getAttribute('stroke-dashoffset'));
    }

    public function test_chart_handles_zero_and_partial_percentages(): void
    {
        $items = [
            ['label' => 'None', 'value' => 0, 'color' => '#FF751F'],
            ['label' => 'Some', 'value' => 25, 'color' => '#FAD68F'],
        ];

        $view = $this->blade('<x-donut-chart :items="$items" />', ['items' => $items]);

        $document = new DOMDocument;
        $this->assertTrue($document->loadXML((string) $view));
        $segments = (new DOMXPath($document))->query('//svg/circle[@pathLength]');

        $this->assertCount(2, $segments);
        $this->assertSame('0 100', $segments->item(0)->getAttribute('stroke-dasharray'));
        $this->assertSame('25 75', $segments->item(1)->getAttribute('stroke-dasharray'));
        $this->assertSame(0.0, (float) $segments->item(1)->getAttribute('stroke-dashoffset'));
    }

    public function test_chart_rejects_percentages_over_one_hundred_in_total(): void
    {
        $items = [
            ['label' => 'First', 'value' => 60, 'color' => '#FF751F'],
            ['label' => 'Second', 'value' => 41, 'color' => '#FAD68F'],
        ];

        $this->expectException(ViewException::class);
        $this->expectExceptionMessage('Donut chart percentages cannot total more than 100.');

        $this->blade('<x-donut-chart :items="$items" />', ['items' => $items]);
    }

    public function test_chart_renders_a_single_full_percentage(): void
    {
        $items = [
            ['label' => 'All', 'value' => 100, 'color' => '#FF751F'],
        ];

        $view = $this->blade('<x-donut-chart :items="$items" />', ['items' => $items]);

        $document = new DOMDocument;
        $this->assertTrue($document->loadXML((string) $view));
        $segments = (new DOMXPath($document))->query('//svg/circle[@pathLength]');

        $this->assertCount(1, $segments);
        $this->assertSame('100 0', $segments->item(0)->getAttribute('stroke-dasharray'));
    }

    public function test_chart_rejects_negative_percentages(): void
    {
        $items = [
            ['label' => 'Invalid', 'value' => -5, 'color' => '#FF751F'],
        ];

        $this->expectException(ViewException::class);
        $this->expectExceptionMessage('Each donut chart item must have a label, color, and percentage between 0 and 100.');

        $this->blade('<x-donut-chart :items="$items" />', ['items' => $items]);
    }
}
