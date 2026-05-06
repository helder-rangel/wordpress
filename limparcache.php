function limpar_cache_global_post_update( $new_status, $old_status, $post ) {
    // 1. Monitora: Publicação de novos posts, atualizações de publicados e envio para lixeira
    // Se o status mudar de/para "publish", precisamos limpar o cache
    if ( $new_status === 'publish' || $old_status === 'publish' ) {

        // 2. Conexão direta e autenticada com o Redis via PhpRedis
        if ( class_exists( 'Redis' ) ) {
            try {
                $redis = new Redis();
                // Conecta ao host e porta padrão
                $redis->connect( '127.0.0.1', 6379 );

                // Autenticação: Substitua pela senha real do Redis
                $redis->auth( 'SUA_SENHA_DO_REDIS_AQUI' );

                // FLUSHDB: Limpa todos os objetos de cache (Object Cache) do banco atual
                $redis->flushDb();

                $redis->close();
            } catch ( Exception $e ) {
                error_log( 'Erro ao limpar Redis via hook: ' . $e->getMessage() );
            }
        }

        // 3. Esvazia o cache de página (Nginx Helper)
        // Isso garante que a home e as páginas Elementor que listam posts sejam renovadas
        if ( has_action( 'rt_nginx_helper_purge_all' ) ) {
            do_action( 'rt_nginx_helper_purge_all' );
        }
    }
}
