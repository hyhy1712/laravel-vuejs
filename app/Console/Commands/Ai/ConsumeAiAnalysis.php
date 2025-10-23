<?php

namespace App\Console\Commands\Ai;

use App\Services\Ai\Analysis\AiAnalysisTaskResultService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Junges\Kafka\Facades\Kafka;
use Junges\Kafka\Message\ConsumedMessage;

class ConsumeAiAnalysis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kafka:consume-ai-analysis';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume messages from ai-analysis Kafka topic';

    /**
     * Execute the console command.
     */
    public function handle(AiAnalysisTaskResultService $aiAnalysisTaskResultService)
    {
        $this->info("$this->description...");

        $consumer = Kafka::consumer()
            ->withBrokers(config('ai_analysis.kafka_brokers'))
            ->withConsumerGroupId(config('ai_analysis.kafka_group_id'))
            ->subscribe($this->getTopics())
            ->withHandler(function (ConsumedMessage $message) use ($aiAnalysisTaskResultService) {
                try {
                    $this->info('Received message from topic ' . $message->getTopicName());

                    Log::info('[Ai analysis] Consumed message from Kafka', [
                        'topic' => $message->getTopicName(),
                        'message' => $message->getBody()
                    ]);

                    $aiAnalysisTaskResultService->processKafkaResult($message->getBody());
                } catch (\Exception $exception) {
                    $this->error('Error while processing message from topic ' . $message->getTopicName());

                    Log::error('[Ai analysis] Kafka consumer error', [
                        'topic' => $message->getTopicName() ?? 'unknown',
                        'message' => $message->getBody() ?? [],
                        'exception' => $exception
                    ]);
                }
            })
            ->build();

        $consumer->consume();
    }

    private function getTopics(): array
    {
        $topics = config('ai_analysis.kafka_topics', []);

        return collect($topics)->pluck('consumer')->toArray();
    }

}
