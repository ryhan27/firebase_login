import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'notification_service.dart';

class FcmTokenCard extends StatefulWidget {
  const FcmTokenCard({super.key});
  @override
  State<FcmTokenCard> createState() => _FcmTokenCardState();
}

class _FcmTokenCardState extends State<FcmTokenCard> {
  String? _token;
  bool _isSubscribed = false;
  bool _isLoadingTopic = false;
  StreamSubscription<String>? _tokenSubscription;

  @override
  void initState() {
    super.initState();
    _loadToken();
    _tokenSubscription = NotificationService.instance.onTokenRefresh.listen((newToken) {
      if (mounted) {
        setState(() {
          _token = newToken;
        });
      }
    });
  }

  Future<void> _loadToken() async {
    final token = await NotificationService.instance.getToken();
    if (mounted) {
      setState(() {
        _token = token;
      });
    }
  }

  Future<void> _copyToken() async {
    if (_token == null || _token!.isEmpty) return;
    await Clipboard.setData(ClipboardData(text: _token!));
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('FCM Token berhasil disalin')),
    );
  }

  Future<void> _toggleTopic(bool subscribe) async {
    setState(() {
      _isLoadingTopic = true;
    });
    try {
      if (subscribe) {
        await NotificationService.instance.subscribeToTopic('kelas');
      } else {
        await NotificationService.instance.unsubscribeFromTopic('kelas');
      }
      if (!mounted) return;
      setState(() {
        _isSubscribed = subscribe;
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            subscribe
                ? 'Berhasil subscribe ke topic kelas'
                : 'Berhasil unsubscribe dari topic kelas',
          ),
        ),
      );
    } finally {
      if (mounted) {
        setState(() {
          _isLoadingTopic = false;
        });
      }
    }
  }
  @override
  void dispose() {
    _tokenSubscription?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.symmetric(vertical: 12),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                const Text(
                  'FCM Device Token',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                IconButton(
                  onPressed: _token == null ? null : _copyToken,
                  icon: const Icon(Icons.copy),
                  tooltip: 'Salin Token',
                ),
              ],
            ),
            const SizedBox(height: 8),
            SelectableText(
              _token ?? 'Memuat FCM token...',
              style: const TextStyle(fontSize: 12),
            ),
            const Divider(height: 24),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Text(
                    'Topic: kelas (${_isSubscribed ? "Subscribed" : "Unsubscribed"})',
                    style: const TextStyle(fontWeight: FontWeight.w500),
                  ),
                ),
                Switch( value: _isSubscribed, onChanged: _isLoadingTopic ? null : _toggleTopic,
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}