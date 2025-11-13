<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Celula;
use App\Models\Aviso;
use App\Models\Campanha;
use App\Models\Conteudo;
use App\Models\Reuniao;
use App\Models\MembroCelula;
use App\Models\Presenca;
use App\Models\PresencaCelula;
use App\Models\ParticipacaoCampanha;
use App\Models\SolicitacaoEntradaCelula;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExemploSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpar dados existentes (opcional - comentar se quiser manter dados)
        // SQLite não suporta FOREIGN_KEY_CHECKS, então desabilitamos temporariamente
        try {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } catch (\Exception $e) {
            // Se não for SQLite, tenta MySQL
            try {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            } catch (\Exception $e2) {
                // Continua normalmente
            }
        }
        
        // Limpar tabelas na ordem correta (respeitando foreign keys)
        DB::table('presenca_celula')->delete();
        DB::table('presencas')->delete();
        DB::table('participacao_campanha')->delete();
        DB::table('solicitacoes_entrada_celula')->delete();
        DB::table('membro_celula')->delete();
        DB::table('reunioes')->delete();
        DB::table('avisos')->delete();
        DB::table('conteudos')->delete();
        DB::table('campanha_celula')->delete();
        DB::table('campanhas')->delete();
        DB::table('celulas')->delete();
        DB::table('users')->delete();
        
        // Resetar sequências (SQLite)
        try {
            DB::statement('DELETE FROM sqlite_sequence WHERE name IN (\'users\', \'celulas\', \'reunioes\', \'presencas\', \'presenca_celula\', \'avisos\', \'campanhas\', \'participacao_campanha\', \'conteudos\', \'solicitacoes_entrada_celula\', \'membro_celula\');');
        } catch (\Exception $e) {
            // Não é SQLite ou não há sequências
        }
        
        // Reabilitar foreign keys
        try {
            DB::statement('PRAGMA foreign_keys = ON;');
        } catch (\Exception $e) {
            try {
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            } catch (\Exception $e2) {
                // Continua normalmente
            }
        }

        // Criar Líderes
        $lider1 = User::create([
            'name' => 'Pedro Silva',
            'email' => 'pedro@exemplo.com',
            'password' => Hash::make('password'),
            'tipo_usuario' => 'Lider',
            'telefone' => '(11) 99999-9999',
            'status' => true,
        ]);

        $lider2 = User::create([
            'name' => 'Ana Costa',
            'email' => 'ana@exemplo.com',
            'password' => Hash::make('password'),
            'tipo_usuario' => 'Lider',
            'telefone' => '(11) 98888-8888',
            'status' => true,
        ]);

        $lider3 = User::create([
            'name' => 'Carlos Mendes',
            'email' => 'carlos@exemplo.com',
            'password' => Hash::make('password'),
            'tipo_usuario' => 'Lider',
            'telefone' => '(11) 97777-7777',
            'status' => true,
        ]);

        // Criar Membros
        $membros = [];
        $nomesMembros = [
            'Maria Santos', 'João Oliveira', 'Fernanda Lima', 'Ricardo Souza',
            'Juliana Alves', 'Bruno Ferreira', 'Patricia Rocha', 'Lucas Martins',
            'Camila Dias', 'Rafael Barbosa', 'Amanda Correia', 'Thiago Araújo',
            'Beatriz Gomes', 'Gabriel Ribeiro', 'Larissa Cardoso', 'Felipe Nunes',
            'Isabela Monteiro', 'Daniel Castro', 'Mariana Teixeira', 'Gustavo Ramos'
        ];

        foreach ($nomesMembros as $index => $nome) {
            $membros[] = User::create([
                'name' => $nome,
                'email' => strtolower(str_replace(' ', '', $nome)) . '@exemplo.com',
                'password' => Hash::make('password'),
                'tipo_usuario' => 'Membro',
                'telefone' => '(11) ' . (90000 + $index) . '-' . str_pad($index, 4, '0', STR_PAD_LEFT),
                'status' => true,
            ]);
        }

        // Criar Células
        $celula1 = Celula::create([
            'nome' => 'Célula de Cafarnaum',
            'descricao' => 'Célula de jovens adultos - Idade: 20-35 anos',
            'localizacao' => 'Rua Dantas 188 - Bairro Rosas',
            'dia_semana' => 'quinta',
            'horario' => '20:00',
            'id_usuario' => $lider1->id,
            'status' => 'ativa',
        ]);

        $celula2 = Celula::create([
            'nome' => 'Célula Betânia',
            'descricao' => 'Célula de casais - Foco em relacionamentos',
            'localizacao' => 'Av. Principal 456 - Centro',
            'dia_semana' => 'sexta',
            'horario' => '19:30',
            'id_usuario' => $lider2->id,
            'status' => 'ativa',
        ]);

        $celula3 = Celula::create([
            'nome' => 'Célula Getsêmani',
            'descricao' => 'Célula de jovens - Idade: 15-25 anos',
            'localizacao' => 'Rua das Flores 789 - Jardim Primavera',
            'dia_semana' => 'sabado',
            'horario' => '18:00',
            'id_usuario' => $lider3->id,
            'status' => 'ativa',
        ]);

        // Associar membros às células
        // Célula 1 - 8 membros
        for ($i = 0; $i < 8; $i++) {
            MembroCelula::create([
                'usuario_id' => $membros[$i]->id,
                'celula_id' => $celula1->id,
                'data_entrada' => Carbon::now()->subDays(rand(30, 180)),
                'status_participacao' => 'ativo',
            ]);
        }

        // Célula 2 - 7 membros
        for ($i = 8; $i < 15; $i++) {
            MembroCelula::create([
                'usuario_id' => $membros[$i]->id,
                'celula_id' => $celula2->id,
                'data_entrada' => Carbon::now()->subDays(rand(30, 180)),
                'status_participacao' => 'ativo',
            ]);
        }

        // Célula 3 - 5 membros
        for ($i = 15; $i < 20; $i++) {
            MembroCelula::create([
                'usuario_id' => $membros[$i]->id,
                'celula_id' => $celula3->id,
                'data_entrada' => Carbon::now()->subDays(rand(30, 180)),
                'status_participacao' => 'ativo',
            ]);
        }

        // Criar Reuniões passadas e futuras
        $reunioes = [];
        
        // Reuniões passadas - Célula 1 (últimos 2 meses) - Quinta-feira
        for ($i = 0; $i < 8; $i++) {
            $data = Carbon::now()->subWeeks($i);
            $data->startOfWeek()->addDays(3); // Quinta-feira
            $reunioes[] = Reuniao::create([
                'celula_id' => $celula1->id,
                'data_reuniao' => $data->format('Y-m-d'),
                'tema' => ['Fé e Perseverança', 'Amor ao Próximo', 'Oração e Comunhão', 'Serviço e Ministério', 'Gratidão e Adoração', 'Discipulado', 'Missão e Evangelismo', 'Vida em Comunidade'][$i % 8],
                'anotacoes' => 'Trazer Bíblia e caderno. Lanche compartilhado.',
            ]);
        }

        // Reuniões futuras - Célula 1
        for ($i = 1; $i <= 4; $i++) {
            $data = Carbon::now()->addWeeks($i);
            $data->startOfWeek()->addDays(3); // Quinta-feira
            Reuniao::create([
                'celula_id' => $celula1->id,
                'data_reuniao' => $data->format('Y-m-d'),
                'tema' => ['Crescimento Espiritual', 'Família e Relacionamentos', 'Propósito de Vida', 'Liderança Cristã'][$i - 1],
                'anotacoes' => 'Confirmar presença até terça-feira.',
            ]);
        }

        // Reuniões passadas - Célula 2 - Sexta-feira
        for ($i = 0; $i < 6; $i++) {
            $data = Carbon::now()->subWeeks($i);
            $data->startOfWeek()->addDays(4); // Sexta-feira
            $reunioes[] = Reuniao::create([
                'celula_id' => $celula2->id,
                'data_reuniao' => $data->format('Y-m-d'),
                'tema' => ['Casamento e Família', 'Comunicação no Casamento', 'Finanças no Lar', 'Educação dos Filhos', 'Intimidade Espiritual', 'Serviço em Conjunto'][$i % 6],
                'anotacoes' => 'Encontro de casais. Trazer prato para compartilhar.',
            ]);
        }

        // Reuniões futuras - Célula 2
        for ($i = 1; $i <= 3; $i++) {
            $data = Carbon::now()->addWeeks($i);
            $data->startOfWeek()->addDays(4); // Sexta-feira
            Reuniao::create([
                'celula_id' => $celula2->id,
                'data_reuniao' => $data->format('Y-m-d'),
                'tema' => ['Planejamento Familiar', 'Crescimento Conjunto', 'Missão como Casal'][$i - 1],
                'anotacoes' => 'Confirmar presença.',
            ]);
        }

        // Reuniões passadas - Célula 3 - Sábado
        for ($i = 0; $i < 5; $i++) {
            $data = Carbon::now()->subWeeks($i);
            $data->startOfWeek()->addDays(5); // Sábado
            $reunioes[] = Reuniao::create([
                'celula_id' => $celula3->id,
                'data_reuniao' => $data->format('Y-m-d'),
                'tema' => ['Identidade em Cristo', 'Amizades Cristãs', 'Escolhas e Decisões', 'Propósito e Vocação', 'Adoração e Louvor'][$i % 5],
                'anotacoes' => 'Encontro de jovens. Atividades dinâmicas.',
            ]);
        }

        // Criar Presenças em Reuniões
        foreach ($reunioes as $reuniao) {
            $membrosCelula = MembroCelula::where('celula_id', $reuniao->celula_id)
                ->where('status_participacao', 'ativo')
                ->get();

            foreach ($membrosCelula as $membroCelula) {
                // 70% de chance de estar presente
                if (rand(1, 100) <= 70) {
                    Presenca::create([
                        'reuniao_id' => $reuniao->id,
                        'usuario_id' => $membroCelula->usuario_id,
                        'presente' => true,
                        'observacoes' => rand(1, 10) <= 2 ? 'Chegou atrasado' : null,
                    ]);
                }
            }
        }

        // Criar Presenças Semanais (últimos 2 meses)
        $celulas = [$celula1, $celula2, $celula3];
        foreach ($celulas as $celula) {
            $membrosCelula = MembroCelula::where('celula_id', $celula->id)
                ->where('status_participacao', 'ativo')
                ->get();

            // Criar presenças semanais para as últimas 8 semanas
            for ($semana = 0; $semana < 8; $semana++) {
                $dataPresenca = Carbon::now()->subWeeks($semana);
                
                // Ajustar para o dia da semana da célula
                switch ($celula->dia_semana) {
                    case 'quinta':
                        $dataPresenca->startOfWeek()->addDays(3); // Quinta-feira
                        break;
                    case 'sexta':
                        $dataPresenca->startOfWeek()->addDays(4); // Sexta-feira
                        break;
                    case 'sabado':
                        $dataPresenca->startOfWeek()->addDays(5); // Sábado
                        break;
                }

                foreach ($membrosCelula as $membroCelula) {
                    // 75% de chance de estar presente
                    if (rand(1, 100) <= 75) {
                        PresencaCelula::create([
                            'celula_id' => $celula->id,
                            'usuario_id' => $membroCelula->usuario_id,
                            'data_presenca' => $dataPresenca->format('Y-m-d'),
                            'presente' => true,
                            'observacoes' => null,
                        ]);
                    } else {
                        // Registrar ausência
                        PresencaCelula::create([
                            'celula_id' => $celula->id,
                            'usuario_id' => $membroCelula->usuario_id,
                            'data_presenca' => $dataPresenca->format('Y-m-d'),
                            'presente' => false,
                            'observacoes' => ['Trabalho', 'Viagem', 'Doença', 'Família'][rand(0, 3)],
                        ]);
                    }
                }
            }
        }

        // Criar Avisos
        $avisos = [
            [
                'titulo' => 'Dia do lanche',
                'mensagem' => 'Não esqueçam de levar os lanches que cada um está proposto a levar, para nosso próximo encontro dia ' . Carbon::now()->addDays(3)->format('d/m') . '!!!',
                'destinatario_id' => $celula1->id,
                'usuario_id' => $lider1->id,
                'prioridade' => 'urgente',
                'data_envio' => Carbon::now()->subHours(2),
            ],
            [
                'titulo' => 'Pedido de oração',
                'mensagem' => 'Nosso amigo André está pedindo orações porque ele acaba de perder um familiar querido.',
                'destinatario_id' => $celula1->id,
                'usuario_id' => $lider1->id,
                'prioridade' => 'oracao',
                'data_envio' => Carbon::now()->subHours(5),
            ],
            [
                'titulo' => 'Retiro de Fim de Semana',
                'mensagem' => 'Lembrem-se do retiro nos dias ' . Carbon::now()->addWeeks(2)->format('d/m') . ' a ' . Carbon::now()->addWeeks(2)->addDays(2)->format('d/m') . '. Confirmem presença até segunda-feira.',
                'destinatario_id' => $celula2->id,
                'usuario_id' => $lider2->id,
                'prioridade' => 'normal',
                'data_envio' => Carbon::now()->subDays(1),
            ],
            [
                'titulo' => 'Celebração de Aniversário',
                'mensagem' => 'Vamos celebrar o aniversário da nossa célula no próximo encontro! Traga um prato para compartilhar.',
                'destinatario_id' => $celula3->id,
                'usuario_id' => $lider3->id,
                'prioridade' => 'normal',
                'data_envio' => Carbon::now()->subHours(12),
            ],
            [
                'titulo' => 'Campanha de Doação',
                'mensagem' => 'Estamos arrecadando roupas e alimentos para famílias carentes. Tragam suas doações no próximo encontro.',
                'destinatario_id' => $celula1->id,
                'usuario_id' => $lider1->id,
                'prioridade' => 'urgente',
                'data_envio' => Carbon::now()->subDays(2),
            ],
        ];

        foreach ($avisos as $avisoData) {
            Aviso::create($avisoData);
        }

        // Criar Campanhas
        $campanha1 = Campanha::create([
            'titulo' => 'Casacos para doação',
            'descricao' => 'Campanha para arrecadar casacos para pessoas em situação de rua durante o inverno',
            'data_inicio' => Carbon::now()->subDays(10),
            'data_fim' => Carbon::now()->addDays(20),
            'criador_id' => $lider1->id,
            'tipo_campanha' => 'doacao', // SQLite ainda usa valores antigos
            'status' => 'ativa',
            'meta_arrecadacao' => 50.00,
        ]);

        $campanha2 = Campanha::create([
            'titulo' => 'Fundos para comprar Cajon',
            'descricao' => 'Arrecadação para comprar instrumentos musicais para a célula',
            'data_inicio' => Carbon::now()->subDays(30),
            'data_fim' => Carbon::now()->subDays(5),
            'criador_id' => $lider1->id,
            'tipo_campanha' => 'financeira', // SQLite ainda usa valores antigos
            'status' => 'inativa',
            'meta_arrecadacao' => 200.00,
        ]);

        $campanha3 = Campanha::create([
            'titulo' => 'Alimentos para Comunidade',
            'descricao' => 'Arrecadação de alimentos não perecíveis para doação à comunidade carente',
            'data_inicio' => Carbon::now()->subDays(5),
            'data_fim' => Carbon::now()->addDays(25),
            'criador_id' => $lider2->id,
            'tipo_campanha' => 'doacao', // SQLite ainda usa valores antigos
            'status' => 'ativa',
            'meta_arrecadacao' => 100.00,
        ]);

        // Associar campanhas às células
        DB::table('campanha_celula')->insert([
            ['campanha_id' => $campanha1->id, 'celula_id' => $celula1->id, 'data_associacao' => Carbon::now()->subDays(10)],
            ['campanha_id' => $campanha1->id, 'celula_id' => $celula2->id, 'data_associacao' => Carbon::now()->subDays(8)],
            ['campanha_id' => $campanha2->id, 'celula_id' => $celula1->id, 'data_associacao' => Carbon::now()->subDays(30)],
            ['campanha_id' => $campanha3->id, 'celula_id' => $celula2->id, 'data_associacao' => Carbon::now()->subDays(5)],
            ['campanha_id' => $campanha3->id, 'celula_id' => $celula3->id, 'data_associacao' => Carbon::now()->subDays(4)],
        ]);

        // Criar Participações em Campanhas
        // Campanha 1 - Material (usar 'outro' para doações de material)
        $participantesCampanha1 = array_slice($membros, 0, 12);
        foreach ($participantesCampanha1 as $participante) {
            ParticipacaoCampanha::create([
                'usuario_id' => $participante->id,
                'campanha_id' => $campanha1->id,
                'data_participacao' => Carbon::now()->subDays(rand(0, 10)),
                'tipo_participacao' => 'outro',
                'quantidade' => rand(1, 5),
                'observacoes' => 'Casacos doados',
                'status' => 'pendente',
            ]);
        }

        // Campanha 2 - Financeiro (usar 'financeira')
        $participantesCampanha2 = array_slice($membros, 0, 8);
        foreach ($participantesCampanha2 as $participante) {
            ParticipacaoCampanha::create([
                'usuario_id' => $participante->id,
                'campanha_id' => $campanha2->id,
                'data_participacao' => Carbon::now()->subDays(rand(5, 30)),
                'tipo_participacao' => 'financeira',
                'valor_doado' => rand(10, 50),
                'observacoes' => 'Doação para instrumentos',
                'status' => 'pendente',
            ]);
        }

        // Campanha 3 - Material (usar 'outro' para doações de material)
        $participantesCampanha3 = array_slice($membros, 8, 10);
        foreach ($participantesCampanha3 as $participante) {
            ParticipacaoCampanha::create([
                'usuario_id' => $participante->id,
                'campanha_id' => $campanha3->id,
                'data_participacao' => Carbon::now()->subDays(rand(0, 5)),
                'tipo_participacao' => 'outro',
                'quantidade' => rand(2, 8),
                'observacoes' => 'Alimentos doados',
                'status' => 'pendente',
            ]);
        }

        // Criar Conteúdos
        $conteudos = [
            [
                'titulo' => 'Palavra ministrada - Nova Vida em Cristo',
                'descricao' => 'O texto bíblico meditado foi Rm 6:1-4, Paulo ensina que não devemos continuar pecando para que a graça aumente. Pelo contrário, quem foi unido a Cristo no batismo morreu para o pecado e, assim como Cristo ressuscitou, deve viver uma nova vida transformada.',
                'tipo' => 'estudo',
                'autor_id' => $lider1->id,
                'celula_id' => $celula1->id,
                'data_publicacao' => Carbon::now()->subDays(2),
                'versiculo_biblico' => 'Rm 6:1-4',
                'tema_estudo' => 'Nova Vida em Cristo',
            ],
            [
                'titulo' => 'Estudo sobre a Videira',
                'descricao' => 'Estudamos João 15:1-8 sobre a videira verdadeira. Jesus é a videira e nós somos os ramos. Precisamos permanecer nele para dar frutos e glorificar o Pai.',
                'tipo' => 'estudo',
                'autor_id' => $lider1->id,
                'celula_id' => $celula1->id,
                'data_publicacao' => Carbon::now()->subDays(5),
                'versiculo_biblico' => 'João 15:1-8',
                'tema_estudo' => 'Permanecer em Cristo',
            ],
            [
                'titulo' => 'Casamento e Família',
                'descricao' => 'Estudo sobre os princípios bíblicos para um casamento sólido e uma família abençoada. Baseado em Efésios 5:22-33.',
                'tipo' => 'estudo',
                'autor_id' => $lider2->id,
                'celula_id' => $celula2->id,
                'data_publicacao' => Carbon::now()->subDays(3),
                'versiculo_biblico' => 'Efésios 5:22-33',
                'tema_estudo' => 'Casamento e Família',
            ],
            [
                'titulo' => 'Identidade em Cristo',
                'descricao' => 'Estudo sobre quem somos em Cristo e nossa identidade como filhos de Deus. Baseado em 1 Pedro 2:9-10.',
                'tipo' => 'estudo',
                'autor_id' => $lider3->id,
                'celula_id' => $celula3->id,
                'data_publicacao' => Carbon::now()->subDays(4),
                'versiculo_biblico' => '1 Pedro 2:9-10',
                'tema_estudo' => 'Identidade em Cristo',
            ],
            [
                'titulo' => 'Oração e Comunhão',
                'descricao' => 'Estudo sobre a importância da oração e da comunhão com Deus e com os irmãos. Baseado em Atos 2:42-47.',
                'tipo' => 'estudo',
                'autor_id' => $lider1->id,
                'celula_id' => $celula1->id,
                'data_publicacao' => Carbon::now()->subDays(7),
                'versiculo_biblico' => 'Atos 2:42-47',
                'tema_estudo' => 'Comunhão',
            ],
        ];

        foreach ($conteudos as $conteudo) {
            Conteudo::create($conteudo);
        }

        // Criar Solicitações de Entrada
        // Criar alguns usuários que ainda não são membros
        $usuarioNovo1 = User::create([
            'name' => 'Roberto Silva',
            'email' => 'roberto@exemplo.com',
            'password' => Hash::make('password'),
            'tipo_usuario' => 'Membro',
            'telefone' => '(11) 96666-6666',
            'status' => true,
        ]);

        $usuarioNovo2 = User::create([
            'name' => 'Sandra Pereira',
            'email' => 'sandra@exemplo.com',
            'password' => Hash::make('password'),
            'tipo_usuario' => 'Membro',
            'telefone' => '(11) 95555-5555',
            'status' => true,
        ]);

        SolicitacaoEntradaCelula::create([
            'usuario_id' => $usuarioNovo1->id,
            'celula_id' => $celula1->id,
            'status' => 'pendente',
            'mensagem' => 'Gostaria de participar desta célula. Tenho interesse em crescer espiritualmente.',
            'data_solicitacao' => Carbon::now()->subDays(2),
        ]);

        SolicitacaoEntradaCelula::create([
            'usuario_id' => $usuarioNovo2->id,
            'celula_id' => $celula2->id,
            'status' => 'aprovada',
            'mensagem' => 'Sou casada e gostaria de participar de uma célula de casais.',
            'data_solicitacao' => Carbon::now()->subDays(5),
            'data_resposta' => Carbon::now()->subDays(3),
        ]);

        $this->command->info('Seeder executado com sucesso!');
        $this->command->info('Usuários criados: ' . User::count());
        $this->command->info('Células criadas: ' . Celula::count());
        $this->command->info('Reuniões criadas: ' . Reuniao::count());
        $this->command->info('Presenças em reuniões: ' . Presenca::count());
        $this->command->info('Presenças semanais: ' . PresencaCelula::count());
        $this->command->info('Avisos criados: ' . Aviso::count());
        $this->command->info('Campanhas criadas: ' . Campanha::count());
        $this->command->info('Conteúdos criados: ' . Conteudo::count());
    }
}
