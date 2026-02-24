<?php

namespace JairoJeffersont\EasyLogger;

/**
 * Classe Logger
 * 
 * Responsável por registrar mensagens de log em arquivos dentro de um diretório específico.
 * 
 * Essa classe facilita o registro de informações relevantes do sistema — como erros, eventos, 
 * depurações ou auditorias — organizadas por nível de log (INFO, ERROR, DEBUG, etc).  
 * Cada log é gravado em um arquivo com a data atual no nome e formatado com data/hora, 
 * nível e um identificador único.
 * 
 * @package Financas\Helpers
 */
class Logger {

    /**
     * Cria uma nova entrada de log em um arquivo.
     *
     * Retorna o ID único do log em caso de sucesso, ou uma mensagem de erro (string) em caso de falha.
     *
     * @param string $logDir Caminho do diretório onde os logs serão armazenados.
     *                       Se não existir, será criado automaticamente.
     * 
     * @param string $filename Nome base do arquivo de log (sem extensão).
     *                         Será sanitizado para conter apenas letras, números, hífens e sublinhados.
     *                         O arquivo final será nomeado como `YYYY-MM-DD_nome.log`.
     * 
     * @param string $message Mensagem a ser registrada no log.
     * 
     * @param string $level Nível do log (ex.: INFO, ERROR, DEBUG).
     *                      Por padrão, utiliza 'INFO'.
     * 
     * @return string Retorna o ID do log gerado em caso de sucesso,
     *                ou a mensagem de erro em caso de falha.
     */
    public static function newLog(string $logDir, string $filename, string $message, string $level = 'INFO'): string {

        try {
            // Verifica se o diretório foi informado
            if (empty(trim($logDir))) {
                return 'O diretório de logs não foi informado.';
            }

            // Verifica se o nome base do arquivo foi informado
            if (empty(trim($filename))) {
                return 'O nome do arquivo de log não foi informado.';
            }

            // Verifica se o diretório de logs existe. Caso contrário, tenta criar com permissões adequadas.
            if (!is_dir($logDir) && !mkdir($logDir, 0755, true)) {
                return "Não foi possível criar o diretório de logs: {$logDir}";
            }

            // Sanitiza o nome do arquivo
            $safeFilename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename);

            // Monta o caminho completo do arquivo
            $logFile = sprintf('%s/%s_%s.log', $logDir, date('Y-m-d'), $safeFilename);

            // Gera um ID único para a entrada
            $uniqueId = uniqid();

            // Formata a mensagem
            $formattedMessage = sprintf(
                "[%s] [%s] [%s] %s%s",
                date('Y-m-d H:i:s'),
                strtoupper($level),
                $uniqueId,
                $message,
                PHP_EOL
            );

            // Grava no arquivo
            if (file_put_contents($logFile, $formattedMessage, FILE_APPEND | LOCK_EX) === false) {
                return "Falha ao gravar no arquivo de log: {$logFile}";
            }

            // Sucesso: retorna o ID do log
            return $uniqueId;
        } catch (\Throwable $e) {
            // Garante que falhas inesperadas não quebrem o fluxo
            return $e->getMessage();
        }
    }
}
